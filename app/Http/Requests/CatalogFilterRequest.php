<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CatalogFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['sometimes', 'nullable', 'string', 'max:100'],
            'category' => ['sometimes', 'nullable', 'string', 'max:80'],
            'min' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'max' => ['sometimes', 'nullable', 'numeric', 'min:0', 'gte:min'],
            'store' => ['sometimes', 'nullable', 'string', 'max:80'],
            'sort' => ['sometimes', 'nullable', 'string', 'in:terlaris,price_asc,price_desc,rating'],
        ];
    }

    public function messages(): array
    {
        return [
            'min.numeric' => 'Harga minimum harus berupa angka.',
            'max.numeric' => 'Harga maksimum harus berupa angka.',
            'max.gte' => 'Harga maksimum tidak boleh lebih kecil dari harga minimum.',
            'sort.in' => 'Urutan produk tidak dikenali.',
        ];
    }
}
