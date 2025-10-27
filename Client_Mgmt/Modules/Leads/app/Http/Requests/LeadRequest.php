<?php

namespace Modules\Leads\Http\Requests;

use Illuminate\Validation\Rule;
use Modules\Clients\Enums\SalutationEnum;
use Modules\Core\Http\Requests\BaseRequest;
use Modules\Leads\Enums\LeadStatusEnum;

class LeadRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'staff_id' => 'required|exists:users,id',
            'pc_suffix' => [
                'required',
                Rule::enum(SalutationEnum::class)
            ],
            'pc_firstname' => 'required|min:2|max:255',
            'pc_lastname' => 'required|min:2|max:255',
            'company' => 'required|min:2|max:255',
            'email' => 'required|email|max:255',
            'phone_no' => 'required|min:7|max:15',
            'website' => 'sometimes|nullable|url|max:255',
            'source' => 'sometimes|nullable|min:2|max:255',
            'status' => [
                'required',
                Rule::enum(LeadStatusEnum::class)
            ],
            'remarks' => 'sometimes|nullable|max:10000',
            'address'=> 'required|array',
            'address.address_line_1' => 'required|min:2|max:255',
            'address.address_line_2' => 'sometimes|nullable|min:2|max:255',
            'address.city' => 'required|min:2|max:255',
            'address.state' => 'required|min:2|max:255',
            'address.country' => 'required|min:2|max:255',
            'address.zip_code' => 'required|min:2|max:255',
        ];
    }
}
