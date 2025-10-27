<?php

namespace Modules\User\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Core\Http\Controllers\BaseController;
use Modules\User\Http\Requests\UserRequest;
use Modules\User\Services\UserService;
use Modules\User\Transformers\UserResource;

class UserController extends BaseController
{
    public function __construct(
        protected UserService $userService,
        protected UserResource $userResource
    ) {
        $this->modelName = "User";
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $filterable = $request->query();
            $data = $this->userService->getAllUser($filterable);
        } catch (\Exception $exception) {
            return $this->handleException($exception);
        }

        return $this->successResponse(
            message: $this->lang('fetch-success'),
            payload: $this->userResource->collection($data),
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param UserRequest $request
     * @return JsonResponse
     */
    public function store(UserRequest $request): JsonResponse
    {
        DB::beginTransaction();

        try {
            $data = $request->validated();
            $this->userService->storeUser($data);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->handleException($exception);
        }

        DB::commit();

        return $this->successResponse(
            message: $this->lang('create-success'),
            responseCode: Response::HTTP_CREATED
        );
    }

    /**
     * Display the specified resource.
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        DB::beginTransaction();

        try {
            $data = $this->userService->getUserById($id);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->handleException($exception);
        }

        DB::commit();

        return $this->successResponse(
            message: $this->lang('fetch-success'),
            payload: $this->userResource->make($data),
        );
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UserRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(UserRequest $request, string $id): JsonResponse
    {
        DB::beginTransaction();

        try {
            $data = $request->validated();
            $this->userService->updateUser($data, $id);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->handleException($exception);
        }

        DB::commit();

        return $this->successResponse(
            message: $this->lang('update-success'),
            responseCode: Response::HTTP_OK
        );
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        DB::beginTransaction();

        try {
            $user = $this->userService->deleteUser($id);
            $this->userService->deletable($user);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->handleException($exception);
        }

        DB::commit();

        return $this->successResponse(
            message: $this->lang('permanent-delete-success')
        );
    }
}
