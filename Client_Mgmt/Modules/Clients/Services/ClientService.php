<?php

namespace Modules\Clients\Services;

use Modules\Core\Services\BaseService;
use Modules\Clients\Repositories\Interfaces\ClientRepositoryInterface;

class ClientService extends BaseService
{
    public function __construct(
        protected ClientRepositoryInterface $clientRepository
    ) {
        $this->modelName = "Client";
        $this->transModulePath = "clients::app";
    }

    /**
     * List all Client
     */
    public function getAllClient(array $filterable, array $relationships = []): object
    {
        $relationships = array_merge($relationships, [
            'user',
            'address',
        ]);

        return $this->clientRepository->fetchAll(
            filterable: $filterable,
            with: $relationships
        );
    }

    /**
     * Store Client
     */
    public function storeClient(array $data): void
    {
        $client = $this->clientRepository->store($data);

        $this->clientRepository->createRelation(
            parent: $client,
            relation: 'address',
            data: $data['address']
        );
    }

    /**
     * Fetch Client by id
     */
    public function getClientById(string $id): object
    {
        return $this->clientRepository->fetch(
            id: $id,
            with: [
                'user',
                'address',
            ]
        );
    }

    /**
     * Update Client
     */
    public function updateClient(array $data, string $id): void
    {
        $client = $this->clientRepository->update(
            data: $data,
            id: $id
        );

        $this->clientRepository->updateRelation(
            parent: $client,
            relation: 'address',
            data: $data['address']
        );
    }

    /**
     * Delete Client
     */
    public function deleteClient(string $id): mixed
    {
        return $this->clientRepository->delete(id: $id);
    }
}
