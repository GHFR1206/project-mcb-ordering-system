<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        ];
    }

    // Custom Pesan Error (Opsional, Bahasa Indonesia)
    public function messages(): array
    {
        return [
            'name.required' => 'Nama menu wajib diisi.',
            'slug.unique' => 'Slug ini sudah digunakan, ganti nama menu.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}