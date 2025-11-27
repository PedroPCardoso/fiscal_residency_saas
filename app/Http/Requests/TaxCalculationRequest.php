<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Services\TaxCalculationService;

class TaxCalculationRequest extends FormRequest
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
        $countries = TaxCalculationService::getAvailableCountries();
        
        return [
            'current_country' => ['required', 'string', 'in:' . implode(',', $countries)],
            'target_country' => ['required', 'string', 'in:' . implode(',', $countries)],
            'income' => ['required', 'numeric', 'min:0'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'current_country.required' => 'O país atual é obrigatório.',
            'current_country.in' => 'País atual inválido.',
            'target_country.required' => 'O país alvo é obrigatório.',
            'target_country.in' => 'País alvo inválido.',
            'income.required' => 'A renda é obrigatória.',
            'income.numeric' => 'A renda deve ser um número.',
            'income.min' => 'A renda deve ser maior ou igual a zero.',
        ];
    }
}
