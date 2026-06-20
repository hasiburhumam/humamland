<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CreditCashbookRequest extends FormRequest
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
            // `id`, `balance_id`, `create_by_id`, `purpose`, `date`, `amount`, `comments`, `is_income`, `status`, `created_at`, `updated_at`
            'balance_id' => 'required',
            'purpose' => 'required',
            'date' => 'required',
            'amount' => 'required|numeric',
            'comments' => 'nullable|max:150'
        ];
    }
}
