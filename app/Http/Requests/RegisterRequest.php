<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'NAMA' => ['required', 'string', 'max:100'],
            'NIS' => ['required', 'string', 'max:30', 'unique:users,NIS'],
            'ALAMAT' => ['required', 'string', 'min:5', 'max:255'],
            'EMAIL' => ['required', 'email:rfc', 'max:255', 'unique:users,EMAIL'],
            'PASSWORD' => ['required', 'string', 'min:8', 'max:72'],
        ];
    }
}
