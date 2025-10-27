<?php

namespace Modules\User\Services\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\UnauthorizedException;
use Laravel\Passport\Http\Controllers\AccessTokenController;
use Modules\Core\Services\BaseService;
use Modules\User\Enums\UserStatusEnum;
use Modules\User\Models\User;
use Modules\User\Repositories\Interfaces\UserRepositoryInterface;

class AuthService extends BaseService
{
    public function __construct(
        protected AccessTokenController $accessTokenController,
        protected UserRepositoryInterface $userRepository
    ) {
       $this->modelName = "User";
       $this->transModulePath = "user::app";
    }

    /**
     * Register
     *
     * @param array $data
     *
     * @return void
     */
    public function register(array $data): void
    {
        $data['password'] = Hash::make($data['password']);
        $this->userRepository->store($data);
    }

    /**
     * Login
     *
     * @param array $credentials
     *
     * @return array
     */
    public function login(array $credentials): array
    {
        // get user through credentials
        $user = $this->validateUser($credentials);

        $token = $this->generateToken($credentials);

        $response = [
            "message" => "login",
            "response" => $token,
        ];

        return $response;
    }

    /**
     * Logout
     *
     * @return void
     */
    public function logout(): void
    {
        $user = Auth::user();
        if ($user && $user->token()) {
            $user->token()->revoke();
        }
    }

    protected function generateToken(array $credentials): array
    {
        $response = Http::asForm()->post(config('app.url') . '/oauth/token', [
            'grant_type' => 'password',
            'client_id' => config('user.passport_client_id'),
            'client_secret' => config('user.passport_client_secret'),
            'username' => $credentials['email'],
            'password' => $credentials['password'],
            'scope' => '',
        ]);

        if (!$response->successful() || !isset($response['access_token'])) {
            throw new UnauthorizedException('Invalid login attempt.');
        }

        return [
            'access_token' => $response['access_token'],
            'refresh_token' => $response['refresh_token'] ?? null,
            'expires_in' => $response['expires_in'] ?? null,
            'token_type' => $response['token_type'] ?? 'Bearer',
        ];
    }

    protected function validateUser(array $credentials): User
    {
        $user = $this->userRepository->getBy(
            column:'email',
            value: $credentials['email']
        );

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw new UnauthorizedException(message: $this->lang("auth.login-error"));
        }

        if ($user->status == UserStatusEnum::INACTIVE->value) {
            throw new UnauthorizedException(
                message: $this->lang("auth.user-inactive")
            );
        }

        return $user;
    }
}