<?php

namespace Modules\Clients\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Clients\Http\Requests\ClientRequest;
use Modules\Core\Http\Controllers\BaseController;
use Modules\Clients\Services\ClientService;
use Modules\Clients\Transformers\ClientResource;

class ClientController extends BaseController
{
    public function __construct(
        protected ClientService $clientsService,
        protected ClientResource $clientsResource
    ) {
        $this->modelName = "Client";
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
            $data = $this->clientsService->getAllClient($filterable);
        } catch (\Exception $exception) {
            return $this->handleException($exception);
        }

        return $this->successResponse(
            message: $this->lang('fetch-success'),
            payload: $this->clientsResource->collection($data),
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param ClientRequest $request
     * @return JsonResponse
     */
    public function store(ClientRequest $request): JsonResponse
    {
        DB::beginTransaction();

        try {
            $data = $request->validated();
            $this->clientsService->storeClient($data);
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
            $data = $this->clientsService->getClientById($id);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->handleException($exception);
        }

        DB::commit();

        return $this->successResponse(
            message: $this->lang('fetch-success'),
            payload: $this->clientsResource->make($data),
        );
    }

    /**
     * Update the specified resource in storage.
     *
     * @param ClientRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(ClientRequest $request, string $id): JsonResponse
    {
        DB::beginTransaction();

        try {
            $data = $request->validated();
            $this->clientsService->updateClient($data, $id);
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
            $this->clientsService->deleteClient($id);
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
