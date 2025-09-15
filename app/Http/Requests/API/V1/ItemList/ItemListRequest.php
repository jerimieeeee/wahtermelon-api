<?php

namespace App\Http\Requests\API\V1\ItemList;

use Illuminate\Foundation\Http\FormRequest;

class ItemListRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id' => 'nullable',
            'added_item' => 'nullable',
            'lib_item_id' => 'nullable|exists:lib_item_claims,id',
            'quantity' => 'required|numeric',
            'unit_price' => 'required|numeric'
        ];
    }
}
