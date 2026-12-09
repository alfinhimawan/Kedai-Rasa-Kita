<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TinjauLaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * AB-57: Tindak lanjut wajib diisi minimal 5 karakter.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'tindak_lanjut' => ['required', 'string', 'min:5'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tindak_lanjut.required' => 'Catatan tindak lanjut wajib diisi.',
            'tindak_lanjut.min' => 'Catatan tindak lanjut minimal 5 karakter.',
        ];
    }
}
