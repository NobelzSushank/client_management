<?php

namespace Modules\User\Services\Auth;

use Carbon\Carbon;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Modules\Core\Services\BaseService;
use Modules\User\Exceptions\InvalidResetTokenException;
use Modules\User\Exceptions\ResetTokenExpiredException;
use Modules\User\Repositories\Interfaces\ForgotPasswordRepositoryInterface;
use Modules\User\Repositories\Interfaces\UserRepositoryInterface;

class ResetPasswordService extends BaseService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository,
        protected ForgotPasswordRepositoryInterface $forgotPasswordRepository,
    ){
        $this->transModulePath = "user::app";
    }

    /**
     * List all ResetPassword
     *
     * @param  array  $data
     *
     * @return void
     */
    public function reset(array $data): void
    {
        $resetPasswordData = $this->forgotPasswordRepository->getFromToken($data["token"]);

        if (!$resetPasswordData) {
            throw new InvalidResetTokenException($this->lang(
                key: "auth.reset-token-invalid"
            ), Response::HTTP_NOT_FOUND);
        }

        if ($resetPasswordData->is_expired) {
            throw new InvalidResetTokenException($this->lang(
                key: "auth.reset-token-invalid"
            ), Response::HTTP_NOT_FOUND);
        }

        if (Carbon::parse($resetPasswordData->expires_at) < Carbon::now()) {
            throw new ResetTokenExpiredException($this->lang(
                key: "auth.reset-token-expired"
            ), Response::HTTP_NOT_FOUND);
        }

        $updateUser["password"] = Hash::make($data["password"]);
        $this->userRepository->update($updateUser, $resetPasswordData->user_id);

        $this->forgotPasswordRepository->update(
            data: [
                "is_expired" => true
            ],
            id: $resetPasswordData->id
        );

        $this->userRepository->revokeToken($resetPasswordData->user_id);
    }
}