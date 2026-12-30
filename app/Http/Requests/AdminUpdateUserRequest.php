<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminUpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && (int) $this->user()->Role === 1;
    }

    public function rules(): array
    {
        $userId = $this->route('id');

        return [
            'edit_namaUser' => ['required', 'string', 'max:100'],
            'edit_nis' => ['required', 'string', 'max:30', Rule::unique('users', 'NIS')->ignore($userId)],
            'edit_alamat' => ['required', 'string', 'min:5', 'max:255'],
            'edit_email' => ['required', 'email:rfc', 'max:255', Rule::unique('users', 'EMAIL')->ignore($userId)],
            'edit_role' => ['required', 'integer', 'in:0,1'],
            'edit_password' => ['nullable', 'string', 'min:8', 'max:72'],
        ];
    }
}
