<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CalendarRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    
    protected function prepareForValidation(): void
    {
        $this->merge([
            'month' => $this->month ?? now()->month,
            'year'  => $this->year ?? now()->year,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'month' => 'required|integer|min:1|max:12',
            'year'  => 'required|integer|min:1900|max:2100',
        ];
    }

    public function messages(): array
    {
        return [
            'month.required' => 'Pole miesiąc jest wymagane.',
            'month.integer'  => 'Miesiąc musi być liczbą.',
            'month.min'      => 'Miesiąc nie może być mniejszy niż 1.',
            'month.max'      => 'Miesiąc nie może być większy niż 12.',
            'year.required'  => 'Pole rok jest wymagane.',
            'year.integer'   => 'Rok musi być liczbą.',
            'year.min'       => 'Rok nie może być mniejszy niż 1900.',
            'year.max'       => 'Rok nie może być większy niż 2100.',
        ];
    }
}
