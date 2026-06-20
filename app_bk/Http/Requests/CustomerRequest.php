<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class CustomerRequest extends FormRequest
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

    // 'name', 'phone', 'email', 'address', 'customer_type',
    public function rules()
    {
        if (!empty($this->route('id'))) {
            $phone_validation = [
                'required', 'min:11', 'max:11',
                Rule::unique('customers')->where(function ($query) {
                    return $query->where('owner_id', owner_merchant_id());
                })->ignore($this->route('id'))
            ];

            $email_validation = [
                'nullable', 'email', 'min:11', 'max:50',
                Rule::unique('customers')->where(function ($query) {
                    return $query->where('owner_id', owner_merchant_id());
                })->ignore($this->route('id'))
            ];
        } else {
            $phone_validation = [
                'required', 'min:11', 'max:11',
                Rule::unique('customers')->where(function ($query) {
                    return $query->where('owner_id', owner_merchant_id());
                }),
            ];

            $email_validation = [
                'nullable', 'email', 'min:11', 'max:50',
                Rule::unique('customers')->where(function ($query) {
                    return $query->where('owner_id', owner_merchant_id());
                }),
            ];
        }

        return [
            'name' => ['required','min:4','max:60'],
            'phone' => $phone_validation,
            'email' => $email_validation,
            'address' => ['nullable','max:250'],
            'customer_type' => ['required']
        ];
    }
}
