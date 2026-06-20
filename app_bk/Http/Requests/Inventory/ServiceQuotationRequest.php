<?php

namespace App\Http\Requests\Inventory;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class ServiceQuotationRequest extends FormRequest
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
                'required', 'min:4', 'max:10',
                Rule::unique('service_quotations')->where(function ($query) {
                    return $query->where('owner_id', owner_merchant_id());
                })->ignore($this->route('id'))
            ];
        } else {
            $unique_validation = [
                'required', 'min:4', 'max:10',
                Rule::unique('service_quotations')->where(function ($query) {
                    return $query->where('owner_id', owner_merchant_id());
                }),
            ];
        }

        return [
            'invoice_no' => $unique_validation,
            'quotation_date' => 'required',
            'customer_id' => 'required',
            'total' => 'required|integer',
            'discount' => 'required|integer',
            'subject' => 'required',
            'comments' => 'nullable|max:250',
            'quotation_items' => 'required',
        ];
    }
}
