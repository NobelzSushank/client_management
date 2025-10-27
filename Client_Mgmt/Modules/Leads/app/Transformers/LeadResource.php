<?php

namespace Modules\Leads\Transformers;

use Modules\Core\Transformers\BaseResource;
use Modules\User\Transformers\AddressResource;
use Modules\User\Transformers\UserResource;

class LeadResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return $this->convert($request, [
            'id' => $this->id,
            'pc_suffix' => $this->pc_suffix,
            'pc_firstname' => $this->pc_firstname,
            'pc_lastname' => $this->pc_lastname,
            'company' => $this->company,
            'email' => $this->email,
            'phone_no' => $this->phone_no,
            'website' => $this->website,
            'source' => $this->source,
            'status' => $this->status,
            'remarks' => $this->remarks,
            'staff_id' => $this->staff_id,
            'staff' => new UserResource($this->whenLoaded('user')),
            'address' => new AddressResource($this->whenLoaded('address')),
        ]);
    }
}
