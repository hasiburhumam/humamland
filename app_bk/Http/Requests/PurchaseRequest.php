<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class PurchaseRequest extends FormRequest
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
        if (!empty($this->route('purchase'))) {
            $unique_validation = [
                'nullable', 'min:4', 'max:10',
                Rule::unique('purchases')->where(function ($query) {
                    return $query->where('owner_id', owner_merchant_id());
                })->ignore($this->route('purchase'))
            ];
        } else {
            $unique_validation = [
                'nullable', 'min:4', 'max:10',
                Rule::unique('purchases')->where(function ($query) {
                    return $query->where('owner_id', owner_merchant_id());
                }),
            ];
        }

        return [
            'invoice_no' => $unique_validation,
            'purchase_date' => 'required',
            'status' => 'required',
            'supplier_id' => 'required',
            'total' => 'required|integer',
            'paid' => 'required|integer',
            'balance_id' => 'nullable',
            'balance_amount' => 'required',
            'subject' => 'nullable|max:250',
            'comment' => 'nullable|max:250',
            'order_items' => 'required',
        ];
    }
}
