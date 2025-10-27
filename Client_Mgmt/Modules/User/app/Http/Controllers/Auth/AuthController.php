<?php

namespace Modules\User\Http\Controllers\Auth;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Modules\Core\Http\Controllers\BaseController;
use Modules\User\Http\Requests\LoginRequest;
use Modules\User\Http\Requests\RegistrationRequest;
use Modules\User\Services\Auth\AuthService;

class AuthController extends BaseController
{
    public function __construct(
        protected AuthService $authService,
    ) {
        $this->modelName = "User";
        $this->transModulePath = "user::app";
    }

    /**
     * Sign up
     *
     * @param UserRequest $request
     *
     * @return Illuminate\Http\JsonResponse
     */
    public function register(RegistrationRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $login = $this->authService->register($request->validated());
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->handleException($exception);
        }
        DB::commit();
        
        return $this->successResponse(
            message: $this->lang(
                key: 'auth.registered-successfully'
            )
        );
    }

    /**
     * Login
     *
     * @param LoginRequest $request
     * @return JsonResponse
     */
    public function login(LoginRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $request = $request->validated();
            $data = $this->authService->login($request);
        } catch (Exception $exception) {
            DB::rollBack();
            return $this->handleException($exception);
        }
        DB::commit();

        return $this->successResponse(
            message: $this->lang(
                key: "auth.{$data["message"]}",
            ),
            payload: $data["response"]
        );
    }

    /**
     * Logout
     *
     * @return JsonResponse
     */
    public function logout(): JsonResponse
    {
        try {
            $this->authService->logout();
        } catch (Exception $exception) {
            return $this->handleException($exception);
        }

        return $this->successResponse(
            message: $this->lang(
                key: "auth.logout"
            ),
        );
    }
}
