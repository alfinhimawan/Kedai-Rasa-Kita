<?php

namespace App\Http\Requests;

use App\Enums\JenisArtikel;
use App\Models\ArtikelPengetahuan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SimpanPanduanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * AB-41, AB-42, AB-43: Validasi artikel pengetahuan (KMS).
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var ArtikelPengetahuan|null $artikel */
        $artikel = $this->route('artikel');
        $idAbaikan = $artikel?->id_artikel;

        return [
            'jenis' => ['required', Rule::enum(JenisArtikel::class)],
            'judul' => [
                'required',
                'string',
                'max:150',
                Rule::unique('artikel_pengetahuan', 'judul')->ignore($idAbaikan, 'id_artikel'),
            ],
            'isi' => ['required', 'string', 'min:20'],
            'id_produk' => [
                Rule::requiredIf(fn () => $this->input('jenis') === JenisArtikel::Resep->value),
                'nullable',
                'integer',
                'exists:produk,id_produk',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'jenis.required' => 'Jenis panduan wajib dipilih.',
            'judul.required' => 'Judul panduan wajib diisi.',
            'judul.max' => 'Judul panduan maksimal 150 karakter.',
            'judul.unique' => 'Judul panduan sudah digunakan.',
            'isi.required' => 'Isi panduan wajib diisi.',
            'isi.min' => 'Isi panduan minimal 20 karakter.',
            'id_produk.required' => 'Produk wajib dipilih untuk artikel jenis Resep.',
            'id_produk.exists' => 'Produk yang dipilih tidak ditemukan.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            // AB-43: Satu produk hanya boleh memiliki satu artikel resep
            if ($this->input('jenis') !== JenisArtikel::Resep->value) {
                return;
            }

            $idProduk = (int) $this->input('id_produk');
            if ($idProduk <= 0) {
                return;
            }

            /** @var ArtikelPengetahuan|null $artikel */
            $artikel = $this->route('artikel');

            $sudahAda = ArtikelPengetahuan::where('jenis', JenisArtikel::Resep->value)
                ->where('id_produk', $idProduk)
                ->when($artikel, fn ($q) => $q->where('id_artikel', '!=', $artikel->id_artikel))
                ->exists();

            if ($sudahAda) {
                $validator->errors()->add('id_produk', 'Produk ini sudah memiliki artikel resep.');
            }
        });
    }
}
