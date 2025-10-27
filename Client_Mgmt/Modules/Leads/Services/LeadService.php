<?php

namespace Modules\Leads\Services;

use Modules\Core\Services\BaseService;
use Modules\Leads\Repositories\Interfaces\LeadRepositoryInterface;

class LeadService extends BaseService
{
    public function __construct(
        protected LeadRepositoryInterface $leadRepository
    ) {
        $this->modelName = "Lead";
        $this->transModulePath = "leads::app";
    }

    /**
     * List all Lead
     */
    public function getAllLead(array $filterable, array $relationships = []): object
    {
        $relationships = array_merge($relationships, [
            'user',
            'address',
        ]);

        return $this->leadRepository->fetchAll(
            filterable: $filterable,
            with: $relationships
        );
    }

    /**
     * Store Lead
     */
    public function storeLead(array $data): void
    {
        $lead = $this->leadRepository->store($data);

        $this->leadRepository->createRelation(
            parent: $lead,
            relation: 'address',
            data: $data['address']
        );
    }

    /**
     * Fetch Lead by id
     */
    public function getLeadById(string $id): object
    {
        return $this->leadRepository->fetch(
            id: $id,
            with: [
                'user',
                'address',
            ]
        );
    }

    /**
     * Update Lead
     */
    public function updateLead(array $data, string $id): void
    {
        $lead = $this->leadRepository->update(
            data: $data,
            id: $id
        );

        $this->leadRepository->updateRelation(
            parent: $lead,
            relation: 'address',
            data: $data['address']
        );
    }

    /**
     * Delete Lead
     */
    public function deleteLead(string $id): mixed
    {
        return $this->leadRepository->delete(id: $id);
    }
}
