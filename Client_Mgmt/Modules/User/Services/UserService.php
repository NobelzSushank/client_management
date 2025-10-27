<?php

namespace Modules\User\Services;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Modules\Core\Services\BaseService;
use Modules\User\Exceptions\CannotDeleteAdminException;
use Modules\User\Exceptions\CannotDeleteSelfException;
use Modules\User\Models\User;
use Modules\User\Repositories\Interfaces\UserRepositoryInterface;

class UserService extends BaseService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {
        $this->modelName = "User";
        $this->transModulePath = "user::app";
    }

    /**
     * List all User
     */
    public function getAllUser(array $filterable, array $relationships = []): object
    {
        $relationships = array_merge($relationships, [
            'address',
            'role',
        ]);
        return $this->userRepository->fetchAll(
            filterable: $filterable,
            with: $relationships
        );
    }

    /**
     * Store User
     */
    public function storeUser(array $data): void
    {
        $user = $this->userRepository->store($data);

        $this->userRepository->createRelation(
            parent: $user,
            relation: 'address',
            data: $data['address']
        );
    }

    /**
     * Fetch User by id
     */
    public function getUserById(string $id): object
    {
        return $this->userRepository->fetch(
            id: $id,
            with: [
                'address',
                'role',
            ]
        );
    }

    /**
     * Update User
     */
    public function updateUser(array $data, string $id): void
    {
        $user = $this->userRepository->update(
            data: $data,
            id: $id
        );

        $this->userRepository->updateRelation(
            parent: $user,
            relation: 'address',
            data: $data['address']
        );
    }

    /**
     * Delete User
     */
    public function deleteUser(string $id): mixed
    {
        return $this->userRepository->delete(id: $id);
    }

    /**
     * Check user before deleting.
     */
    public function deletable(User $user): void
    {
        if ($user->id == Auth::user()->id) {
            throw new CannotDeleteSelfException(
                message: "Users cannot delete themselves",
                code: Response::HTTP_FORBIDDEN
            );
        }

        if ($user->hasRole("super-admin")) {
            throw new CannotDeleteAdminException(
                message: "Super Admin cannot be deleted",
                code: Response::HTTP_FORBIDDEN
            );
        }
    }
}
