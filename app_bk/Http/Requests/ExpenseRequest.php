<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExpenseRequest extends FormRequest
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
            'purpose_id' => ['required'],
            'date' => ['required'],
            'amount' => ['required', 'max:11'],
            'balance_id' => ['required'],
            'comment' => ['nullable', 'max:150']
        ];
    }
}
