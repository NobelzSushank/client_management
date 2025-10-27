<?php

namespace Modules\User\Repositories;

use Laravel\Passport\Token;
use Modules\Core\Repositories\BaseRepository;
use Modules\User\Models\User;
use Modules\User\Repositories\Interfaces\UserRepositoryInterface;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public $model;

    public function __construct(User $user)
    {
        $this->model = $user;
        parent::__construct();
    }

    /**
     * Revokes token of a deactivated user
     *
     * @param string $id
     *
     * @return void
     */
    public function revokeToken(string $id): void
    {
        $tokens = Token::where('user_id', $id)->get();
        foreach ($tokens as $token) {
            $token->revoke();
        }
    }
}