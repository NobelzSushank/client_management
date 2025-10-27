<?php

namespace Modules\User\Http\Requests;

use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Modules\Core\Http\Requests\BaseRequest;
use Modules\User\Enums\UserStatusEnum;

class UserRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the store request.
     */
    public function store(): array
    {
        return [
            'name' => 'required|min:2|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required',
            'first_name' => 'required|min:2|max:255',
            'last_name' => 'required|min:2|max:255',
            'phone_no' => 'required|min:7|max:15',
            'dob' => 'sometimes|nullable|date_format:Y-m-d',
            'status' => [
                'required',
                Rule::enum(UserStatusEnum::class)
            ],
            "role_id" => "required|string|exists:roles,id",
            'address'=> 'required|array',
            'address.address_line_1' => 'required|min:2|max:255',
            'address.address_line_2' => 'sometimes|nullable|min:2|max:255',
            'address.city' => 'required|min:2|max:255',
            'address.state' => 'required|min:2|max:255',
            'address.country' => 'required|min:2|max:255',
            'address.zip_code' => 'required|min:2|max:255',
        ];
    }

    /**
     * Get the validation rules that apply to the update request.
     */
    public function update(): array
    {
        return [
            'name' => 'required|min:2|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($this->user)
            ],
            'first_name' => 'required|min:2|max:255',
            'last_name' => 'required|min:2|max:255',
            'phone_no' => 'required|min:7|max:15',
            'dob' => 'sometimes|nullable|date_format:Y-m-d',
            'status' => [
                'required',
                Rule::enum(UserStatusEnum::class)
            ],
            "role_id" => "required|string|exists:roles,id",
            'address'=> 'required|array',
            'address.address_line_1' => 'required|min:2|max:255',
            'address.address_line_2' => 'sometimes|nullable|min:2|max:255',
            'address.city' => 'required|min:2|max:255',
            'address.state' => 'required|min:2|max:255',
            'address.country' => 'required|min:2|max:255',
            'address.zip_code' => 'required|min:2|max:255',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'username',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'password' => Hash::make('password'),
        ]);
    }


}
