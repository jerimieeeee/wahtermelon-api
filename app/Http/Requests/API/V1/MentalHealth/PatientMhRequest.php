<?php

namespace App\Http\Requests\API\V1\MentalHealth;

use Illuminate\Foundation\Http\FormRequest;

class PatientMhRequest extends FormRequest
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
            'patient_id' => 'required|exists:patients,id',
            'treatment_start' => 'required|date',
            'treatment_end' => 'nullable',
            'treatment_done' => 'required|boolean',
            'treatment_remarks' => 'nullable|string|max:255',
        ];
        //|date|after_or_equal:treatment_start
    }
}
