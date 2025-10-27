<?php

namespace Modules\User\Repositories;

use Modules\Core\Repositories\BaseRepository;
use Modules\Core\Traits\Slugify;
use Modules\User\Models\Role;
use Modules\User\Repositories\Interfaces\RoleRepositoryInterface;

class RoleRepository extends BaseRepository implements RoleRepositoryInterface
{
    use Slugify;
    
    public $model;

    public function __construct(Role $role)
    {
        $this->model = $role;
        parent::__construct();
    }

    public function createSlug(string $slug): string
    {
        return $this->slugify($slug);
    }
}
