<?php

namespace Modules\User\Transformers;

use Modules\Core\Transformers\BaseResource;

class RoleResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return $this->convert($request, [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
        ], false);
    }
}
