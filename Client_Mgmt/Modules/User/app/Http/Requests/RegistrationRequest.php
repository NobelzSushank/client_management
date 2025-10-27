<?php

namespace Modules\User\Http\Requests;

use Modules\Core\Http\Requests\BaseRequest;

class RegistrationRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            "name" => "required|min:2|max:255",
            "email" => "required|email|min:2|max:255|unique:users,email",
            "password" => "required|min:8|confirmed",
        ];
    }

}
