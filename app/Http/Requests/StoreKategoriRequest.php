<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKategoriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && (int) $this->user()->Role === 1;
    }

    public function rules(): array
    {
        return [
            'namaKategori' => ['required', 'string', 'max:50', 'unique:kategori,Nama_Kategori'],
        ];
    }
}
