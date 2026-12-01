<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        $order = $this->route('order');

        return (bool) $this->user()
            && $this->user()->role === 'customer'
            && $order?->user_id === $this->user()->id
            && in_array($order->status, Order::REVIEWABLE_STATUSES, true);
    }

    public function rules(): array
    {
        $order = $this->route('order');

        return [
            'product_id' => [
                'required',
                'integer',
                Rule::exists('order_items', 'product_id')
                    ->where('order_id', $order->id)
                    ->whereNotNull('product_id'),
            ],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:500'],
            'photo' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'direct_photo' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required' => 'Produk yang diulas wajib dipilih.',
            'product_id.exists' => 'Produk ini tidak ditemukan dalam pesananmu.',
            'rating.required' => 'Rating wajib dipilih.',
            'rating.between' => 'Rating harus antara 1 sampai 5 bintang.',
            'comment.max' => 'Komentar maksimal 500 karakter.',
            'photo.image' => 'Foto harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
            'direct_photo.image' => 'Foto harus berupa gambar.',
            'direct_photo.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'direct_photo.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
