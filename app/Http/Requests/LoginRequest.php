<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'EMAIL' => ['required', 'email:rfc', 'max:255'],
            'PASSWORD' => ['required', 'string', 'min:5', 'max:72'],
        ];
    }
}
