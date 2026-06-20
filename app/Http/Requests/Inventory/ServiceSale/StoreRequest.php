<?php

namespace App\Http\Requests\Inventory\ServiceSale;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
        return [
            'invoice_no' => [
                'required', 'min:4', 'max:10',
                Rule::unique('sales')->where(function ($query) {
                    return $query->where('owner_id', owner_merchant_id())->where('sale_type', 'service');
                }),
            ],
            'sale_date' => 'required',
            'customer_id' => 'required',
            'total' => 'required|integer',
            'discount' => 'required|integer',
            'shipping_cost' => 'required|integer',
            'balance_id' => 'nullable',
            'paid' => 'required|integer',
            'due' => 'required|integer',
            'subject' => 'required|max:200',
            'comment' => 'nullable',
            'status' => 'required',
            'sale_items' => 'required',
        ];
    }
}
