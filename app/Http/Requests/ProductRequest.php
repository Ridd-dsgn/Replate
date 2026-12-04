<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'merchant';
    }

    public function rules(): array
    {
        $deadline = ['required', 'date'];

        if ($this->deadlineChanged()) {
            $deadline[] = 'after:now';
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'normal_price' => ['required', 'numeric', 'gt:0'],
            'surplus_price' => ['required', 'numeric', 'gt:0', 'lte:normal_price'],
            'stock' => ['required', 'integer', 'min:0'],
            'pickup_deadline' => $deadline,
            'status' => ['required', 'in:active,inactive'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama produk wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'normal_price.gt' => 'Harga normal harus lebih dari 0.',
            'surplus_price.gt' => 'Harga surplus harus lebih dari 0.',
            'surplus_price.lte' => 'Harga surplus tidak boleh melebihi harga normal.',
            'stock.min' => 'Stok tidak boleh negatif.',
            'pickup_deadline.after' => 'Batas pengambilan harus setelah waktu sekarang.',
        ];
    }

    private function deadlineChanged(): bool
    {
        $product = $this->route('product');

        if (! $product) {
            return true; // produk baru
        }

        try {
            $old = Carbon::parse($product->pickup_deadline)->format('Y-m-d H:i');
            $new = Carbon::parse($this->input('pickup_deadline'))->format('Y-m-d H:i');
        } catch (\Throwable $e) {
            return true;
        }

        return $old !== $new;
    }
}