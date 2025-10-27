<?php

namespace Modules\User\Http\Requests;

use Modules\Core\Http\Requests\BaseRequest;

class ResetPasswordRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'password' => 'required|min:8|confirmed',
            'token' => 'required',
        ];
    }

}
