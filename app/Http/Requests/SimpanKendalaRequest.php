<?php

namespace App\Http\Requests;

use App\Enums\JenisArtikel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpanKendalaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * AB-55: Uraian wajib 5-500 karakter; id_artikel opsional khusus jenis panduan_masalah.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'uraian' => ['required', 'string', 'min:5', 'max:500'],
            'id_artikel' => [
                'nullable',
                'integer',
                Rule::exists('artikel_pengetahuan', 'id_artikel')
                    ->where('jenis', JenisArtikel::PanduanMasalah->value),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'uraian.required' => 'Uraian kendala wajib diisi.',
            'uraian.min' => 'Uraian kendala minimal 5 karakter.',
            'uraian.max' => 'Uraian kendala maksimal 500 karakter.',
            'id_artikel.exists' => 'Panduan yang ditautkan harus berupa artikel jenis Panduan Masalah.',
        ];
    }
}
