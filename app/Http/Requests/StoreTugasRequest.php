<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTugasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'DESK_TUGAS' => ['required', 'string', 'max:255'],
            'TENGGAT_WAKTU' => ['required', 'date'],
            'STATUS' => ['required', 'boolean'],
            'Skala_Prioritas' => ['required', 'boolean'],
            'jadwalharian_id' => ['required', 'integer', 'exists:jadwalharian,id'],
            'CATATAN' => ['nullable', 'string', 'max:500'],
        ];
    }
}
