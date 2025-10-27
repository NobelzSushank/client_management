<?php

namespace Modules\Leads\Repositories;

use Modules\Core\Repositories\BaseRepository;
use Modules\Leads\Models\Lead;
use Modules\Leads\Repositories\Interfaces\LeadRepositoryInterface;

class LeadRepository extends BaseRepository implements LeadRepositoryInterface
{
    public $model;

    public function __construct(Lead $lead)
    {
        $this->model = $lead;
        parent::__construct();
    }
}
