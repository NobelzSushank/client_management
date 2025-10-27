<?php

namespace Modules\User\Repositories\Interfaces;

use Modules\Core\Repositories\Interfaces\BaseRepositoryInterface;
use Modules\User\Models\ForgotPassword;

interface ForgotPasswordRepositoryInterface extends BaseRepositoryInterface
{
    public function getFromToken(string $data): ?ForgotPassword;
}