<?php

namespace Modules\User\Transformers;

use Modules\Core\Transformers\BaseResource;

class UserResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return $this->convert($request, [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'phone_no' => $this->phone_no,
            'dob' => $this->dob,
            'status' => $this->status,
            'role_id' => $this->role_id,
            'address' => new AddressResource($this->whenLoaded('address')),
            'role' => new RoleResource($this->whenLoaded('role')),
        ], false);
    }
}
