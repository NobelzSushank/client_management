<?php

namespace Modules\User\Services;

use Illuminate\Http\Response;
use Modules\Core\Services\BaseService;
use Modules\User\Exceptions\UserAssociatedException;
use Modules\User\Repositories\Interfaces\RoleRepositoryInterface;

class RoleService extends BaseService
{
    public function __construct(
        protected RoleRepositoryInterface $roleRepository
    ) {
        $this->modelName = "Role";
        $this->transModulePath = "user::app";
    }

    /**
     * List all Role
     */
    public function getAllRole(array $filterable, array $relationships = []): object
    {
        return $this->roleRepository->fetchAll(
            filterable: $filterable,
            with: $relationships
        );
    }

    /**
     * Store Role
     */
    public function storeRole(array $data): void
    {
        $data['slug'] = $this->roleRepository->createSlug($data["slug"] ?? $data["name"]);

        $this->roleRepository->store($data);
    }

    /**
     * Fetch Role by id
     */
    public function getRoleById(string $id): object
    {
        return $this->roleRepository->fetch(
            id: $id,
        );
    }

    /**
     * Update Role
     */
    public function updateRole(array $data, string $id): void
    {
        $this->roleRepository->update(
            data: $data,
            id: $id
        );
    }

    /**
     * Delete Role
     */
    public function deleteRole(string $id): mixed
    {
        $role = $this->getRoleById($id);

        if ($role->users->isNotEmpty()) {
            throw new UserAssociatedException(
                message: $this->lang(
                    key: "role.user-associated",
                    parameters: ["name" => "role"]
                ),
                code: Response::HTTP_BAD_REQUEST
            );
        }

        return $this->roleRepository->delete(id: $id);
    }
}
