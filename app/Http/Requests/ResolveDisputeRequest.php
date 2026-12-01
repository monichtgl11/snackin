<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResolveDisputeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'decision' => ['required', 'in:refund,continue,rejected'],
            'admin_note' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'decision.in' => 'Keputusan tidak dikenali.',
            'admin_note.required' => 'Catatan admin wajib diisi.',
            'admin_note.min' => 'Catatan admin minimal 10 karakter.',
        ];
    }
}
