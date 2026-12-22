<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\TransactionType;
use App\Models\Category;
use App\Support\Icons;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class SaveCategoryRequest extends FormRequest
{
    protected $errorBag = 'category';

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $category = $this->route('category');
        $inputType = $this->input('type');
        // Jenis kategori yang sudah ada tidak bisa diubah, jadi input type hanya dipakai saat membuat.
        $type = $category instanceof Category ? $category->type->value : (is_string($inputType) ? $inputType : '');

        return [
            ...($category instanceof Category ? [] : [
                'type' => ['bail', 'required', 'string', Rule::enum(TransactionType::class)],
            ]),
            'name' => [
                'bail', 'required', 'string', 'max:40',
                Rule::unique(Category::class)->where('type', $type)->ignore($category),
            ],
            'icon' => ['bail', 'required', 'string', Rule::in(array_keys(Icons::CATEGORY))],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'type' => 'Jenis kategori tidak valid.',
            'name.required' => 'Isi nama kategorinya dulu.',
            'name.max' => 'Nama kategori maksimal 40 karakter.',
            'name.unique' => 'Nama ini sudah dipakai. Cek juga di arsip.',
            'icon' => 'Pilih salah satu ikon.',
        ];
    }
}
