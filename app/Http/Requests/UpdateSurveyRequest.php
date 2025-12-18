<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSurveyRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'form_id' => ['required', 'exists:forms,id'],
            'frequency_code' => ['required', 'string'],
            'period_month' => ['required_if:frequency_code,MONTHLY', 'nullable', 'integer', 'between:1,12'],
            'period_quarter' => ['required_if:frequency_code,QUARTERLY', 'nullable', 'string'],
            'period_semester' => ['required_if:frequency_code,SEMESTER', 'nullable', 'integer', 'in:1,2'],
            'period_year' => ['required', 'integer', 'digits:4'],
            'date_range' => ['required', 'string'],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama survei wajib diisi',
            'name.max' => 'Nama survei maksimal 255 karakter',
            'form_id.required' => 'Form wajib dipilih',
            'form_id.exists' => 'Form yang dipilih tidak valid',
            'frequency_code.required' => 'Frekuensi wajib dipilih',
            'period_month.required_if' => 'Bulan periode wajib dipilih untuk frekuensi bulanan',
            'period_quarter.required_if' => 'Triwulan periode wajib dipilih untuk frekuensi triwulanan',
            'period_semester.required_if' => 'Semester periode wajib dipilih untuk frekuensi semester',
            'period_year.required' => 'Tahun periode wajib dipilih',
            'date_range.required' => 'Rentang tanggal wajib diisi',
        ];
    }
}
