<?php

namespace Modules\User\Services\Auth;

use Carbon\Carbon;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Str;
use Modules\Core\Services\BaseService;
use Modules\User\Repositories\Interfaces\ForgotPasswordRepositoryInterface;
use Modules\User\Repositories\Interfaces\UserRepositoryInterface;

class ForgotPasswordService extends BaseService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository,
        protected ForgotPasswordRepositoryInterface $forgotPasswordRepository,
    ) {
        $this->transModulePath = "user::app";
    }

    /**
     * Forgot Password for User
     *
     * @param  array  $data
     *
     * @return void
     */
    public function forgot(array $data): void
    {
        $user = $this->userRepository->getBy(
            column: "email",
            value: $data["email"]
        );

        $token = Str::random(32);
        $hashToken = md5($token);
        $expire = Carbon::now()->addMinutes(config('user.verification_expire', 60))->toDateTimeString();

        $data = array_merge($data, [
            "user_id" => $user->id,
            "token" => $hashToken,
            "expires_at" => $expire
        ]);

        $this->forgotPasswordRepository->store($data);
        
        Event::dispatch("forgotPassword", $hashToken);
    }
}