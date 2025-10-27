<?php

namespace Modules\User\Http\Requests;

use Illuminate\Validation\Rule;
use Modules\Core\Http\Requests\BaseRequest;

class RoleRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the store request.
     */
    public function store(): array
    {
        return [
            'name' => 'required|min:2|max:255|unique:roles,name',
            'description' => 'required|min:10|max:2000'
        ];
    }

    /**
     * Get the validation rules that apply to the update request.
     */
    public function update(): array
    {
        return [
            'name' => [
                'required',
                'min:2',
                'max:255',
                Rule::unique('roles', 'name')->ignore($this->role)
            ],
            'description' => 'required|min:10|max:2000'
        ];
    }
}
