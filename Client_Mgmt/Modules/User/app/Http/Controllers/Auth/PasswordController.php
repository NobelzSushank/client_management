<?php

namespace Modules\User\Http\Controllers\Auth;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Core\Http\Controllers\BaseController;
use Modules\User\Http\Requests\ForgotPasswordRequest;
use Modules\User\Http\Requests\ResetPasswordRequest;
use Modules\User\Services\Auth\ForgotPasswordService;
use Modules\User\Services\Auth\ResetPasswordService;

class PasswordController extends BaseController
{
    public function __construct(
        protected ForgotPasswordService $forgotPasswordService,
        protected ResetPasswordService $resetPasswordService
    ) {
    }   
    
    /**
     * Forgot password
     *
     * @param Modules\User\Http\Requests\Auth\ForgotPasswordRequest $request
     *
     * @return Illuminate\Http\JsonResponse
     */
    public function forgot(ForgotPasswordRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $this->forgotPasswordService->forgot($data);
        } catch (\Exception $exception) {
            DB::rollBack();

            return $this->handleException($exception);
        }
        DB::commit();

        return $this->successResponse(
            message: $this->lang(
                key: 'auth.reset-password-email',
                module: 'user::app'
            ),
            responseCode: Response::HTTP_CREATED
        );
    }

    /**
     * Request reset password
     *
     * @param Modules\User\Http\Requests\Auth\ResetPasswordRequest $request
     *
     * @return Illuminate\Http\JsonResponse
     */
    public function reset(ResetPasswordRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $this->resetPasswordService->reset($data);
        } catch (\Exception $exception) {
            DB::rollBack();

            return $this->handleException($exception);
        }
        DB::commit();

        return $this->successResponse(
            message: $this->lang('reset-password'),
            responseCode: Response::HTTP_CREATED
        );
    }
}
