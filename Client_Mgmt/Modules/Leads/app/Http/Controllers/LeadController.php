<?php

namespace Modules\Leads\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Core\Http\Controllers\BaseController;
use Modules\Leads\Http\Requests\LeadRequest;
use Modules\Leads\Services\LeadService;
use Modules\Leads\Transformers\LeadResource;

class LeadController extends BaseController
{
    public function __construct(
        protected LeadService $leadsService,
        protected LeadResource $leadsResource
    ) {
        $this->modelName = "Lead";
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
            $data = $this->leadsService->getAllLead($filterable);
        } catch (\Exception $exception) {
            return $this->handleException($exception);
        }

        return $this->successResponse(
            message: $this->lang('fetch-success'),
            payload: $this->leadsResource->collection($data),
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param LeadRequest $request
     * @return JsonResponse
     */
    public function store(LeadRequest $request): JsonResponse
    {
        DB::beginTransaction();

        try {
            $data = $request->validated();
            $this->leadsService->storeLead($data);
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
            $data = $this->leadsService->getLeadById($id);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->handleException($exception);
        }

        DB::commit();

        return $this->successResponse(
            message: $this->lang('fetch-success'),
            payload: $this->leadsResource->make($data),
        );
    }

    /**
     * Update the specified resource in storage.
     *
     * @param LeadRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(LeadRequest $request, string $id): JsonResponse
    {
        DB::beginTransaction();

        try {
            $data = $request->validated();
            $this->leadsService->updateLead($data, $id);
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
            $this->leadsService->deleteLead($id);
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
