<?php

namespace App\Http\Requests\Inventory;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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

            $code_validation = [
                'nullable', 'max:6', 'min:3',
                Rule::unique('products')->where(function ($query) {
                    return $query->where('owner_id', owner_merchant_id());
                })->ignore($this->route('id')),
            ];
        } else {
            $code_validation = [
                'nullable', 'max:6', 'min:3',
                Rule::unique('products')->where(function ($query) {
                    return $query->where('owner_id', owner_merchant_id());
                }),
            ];
        }

        return [
            'name' => 'required',
            'category_id' => 'required',
            'price' => 'required',
            'purchase_price' => 'required',
            'stock' => 'required',
            'details' => 'required',
            'show_sales' => 'required',
            'manual_stock' => 'required',
            'attribute_id' => 'nullable',
            'variants' => 'nullable',
            'code' => $code_validation
        ];
    }
}
