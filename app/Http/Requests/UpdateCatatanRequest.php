<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCatatanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'hari' => ['required', 'date'],
            'kegiatan' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'integer', 'exists:kategori,id'],
        ];
    }
}
