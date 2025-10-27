<?php

namespace Modules\Clients\Repositories;

use Modules\Core\Repositories\BaseRepository;
use Modules\Clients\Models\Client;
use Modules\Clients\Repositories\Interfaces\ClientRepositoryInterface;

class ClientRepository extends BaseRepository implements ClientRepositoryInterface
{
    public $model;

    public function __construct(Client $client)
    {
        $this->model = $client;
        parent::__construct();
    }
}
