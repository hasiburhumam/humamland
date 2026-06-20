<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class DebitCashbookRequest extends FormRequest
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
            'balance_id' => 'required',
            'purpose' => 'required',
            'date' => 'required',
            'amount' => 'required|numeric',
            'comments' => 'required|max:150',
            'imageName' => 'required',
        ];
    }
}
