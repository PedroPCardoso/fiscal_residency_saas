<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuestionnaireRequest extends FormRequest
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
            'data' => ['required', 'array'],
            'data.current_country' => ['required', 'string'],
            'data.annual_income' => ['required', 'numeric', 'min:0'],
            'data.assets' => ['nullable', 'numeric', 'min:0'],
            'data.profession' => ['nullable', 'string'],
            'data.family_status' => ['nullable', 'string'],
            'data.target_countries' => ['nullable', 'array'],
            'data.move_timeframe' => ['nullable', 'string'],
            'data.priorities' => ['nullable', 'array'],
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
            'data.required' => 'Os dados do questionário são obrigatórios.',
            'data.array' => 'Os dados devem estar em formato de array.',
            'data.current_country.required' => 'O país atual é obrigatório.',
            'data.annual_income.required' => 'A renda anual é obrigatória.',
            'data.annual_income.numeric' => 'A renda anual deve ser um número.',
        ];
    }
}
