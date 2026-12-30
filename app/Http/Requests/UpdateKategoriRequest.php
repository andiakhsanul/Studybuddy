<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKategoriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && (int) $this->user()->Role === 1;
    }

    public function rules(): array
    {
        $kategoriId = $this->route('id');

        return [
            'edit_namaKategori' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kategori', 'Nama_Kategori')->ignore($kategoriId),
            ],
        ];
    }
}
