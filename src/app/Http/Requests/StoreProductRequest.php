<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
            'is_available' => 'boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    // Custom Pesan Error (Opsional, Bahasa Indonesia)
    public function messages(): array
    {
        return [
            'name.required' => 'Nama menu wajib diisi.',
            'slug.unique' => 'Slug ini sudah digunakan, ganti nama menu.',
            'category_id.required' => 'Wajib memilih kategori.',
            'price.required' => 'Harga wajib diisi.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}