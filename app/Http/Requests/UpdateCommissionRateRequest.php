<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCommissionRateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'rate' => ['required', 'numeric', 'min:0', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'rate.required' => 'Rate komisi wajib diisi.',
            'rate.numeric' => 'Rate komisi harus berupa angka.',
            'rate.min' => 'Rate komisi tidak boleh negatif.',
            'rate.max' => 'Rate komisi maksimal 50%.',
        ];
    }
}
