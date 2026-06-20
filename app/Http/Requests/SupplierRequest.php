<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class SupplierRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {

        if (!empty($this->route('id'))) {
            $unique_validation = [
                'required', 'min:11', 'max:11',
                Rule::unique('suppliers')->where(function ($query) {
                    return $query->where('owner_id', owner_merchant_id());
                })->ignore($this->route('id'))
            ];
        } else {
            $unique_validation = [
                'required', 'min:11', 'max:11',
                Rule::unique('suppliers')->where(function ($query) {
                    return $query->where('owner_id', owner_merchant_id());
                }),
            ];
        }

        return [
            'name' => 'nullable',
            'opening_balance' => 'required',
            'company_name' => 'required',
            'address' => 'required',
            'phone' => $unique_validation,
        ];
    }
}
