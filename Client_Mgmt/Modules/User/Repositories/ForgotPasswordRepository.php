<?php

namespace Modules\User\Repositories;

use Modules\Core\Repositories\BaseRepository;
use Modules\User\Models\ForgotPassword;
use Modules\User\Repositories\Interfaces\ForgotPasswordRepositoryInterface;

class ForgotPasswordRepository extends BaseRepository implements ForgotPasswordRepositoryInterface
{
    public $model;

    public function __construct(ForgotPassword $forgotPassword)
    {
        $this->model = $forgotPassword;
        parent::__construct();
    }

    /**
     * Query database to get user by token
     *
     * @param string $data
     * @return object|null
     */
    public function getFromToken(string $data): ?ForgotPassword
    {
        return $this->model::whereToken($data)->first();
    }
}