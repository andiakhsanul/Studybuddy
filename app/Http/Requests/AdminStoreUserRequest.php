<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminStoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && (int) $this->user()->Role === 1;
    }

    public function rules(): array
    {
        return [
            'namaUser' => ['required', 'string', 'max:100'],
            'nis' => ['required', 'string', 'max:30', 'unique:users,NIS'],
            'alamat' => ['required', 'string', 'min:5', 'max:255'],
            'email' => ['required', 'email:rfc', 'max:255', 'unique:users,EMAIL'],
            'password' => ['required', 'string', 'min:8', 'max:72'],
            'role' => ['sometimes', 'integer', 'in:0,1'],
        ];
    }
}
