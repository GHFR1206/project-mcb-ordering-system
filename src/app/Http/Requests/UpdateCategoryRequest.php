<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
     public function rules(): array
    {
        $categoryId = $this->route('category')->id ?? $this->route('category');
        
        return [
            'name' => 'required|string|max:255',
            'slug' => [
                'required', 
                'string', 
                'max:255', 
                \Illuminate\Validation\Rule::unique('categories', 'slug')->ignore($categoryId)
            ],
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama menu wajib diisi.',
            'slug.unique' => 'Slug ini sudah digunakan kategori lain.',
        ];
    }
}
