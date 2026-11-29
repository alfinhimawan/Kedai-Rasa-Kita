<?php

namespace App\Http\Requests;

use App\Enums\JenisLayanan;
use App\Enums\MetodeBayar;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpanTransaksiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Bila pesanan belum berisi produk, tampilkan pesan keranjang kosong terlebih dahulu (UJ-07)
        if (empty($this->input('items')) || ! is_array($this->input('items'))) {
            return [
                'items' => ['required', 'array', 'min:1'],
            ];
        }

        return [
            'jenis_layanan' => ['required', Rule::enum(JenisLayanan::class)],
            'metode_bayar' => ['required', Rule::enum(MetodeBayar::class)],
            'catatan' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_produk' => [
                'required',
                'integer',
                Rule::exists('produk', 'id_produk')->where('aktif', 1),
            ],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'jenis_layanan.required' => 'Pilih jenis layanan.',
            'jenis_layanan.Illuminate\Validation\Rules\Enum' => 'Pilih jenis layanan.',
            'metode_bayar.required' => 'Pilih metode bayar.',
            'metode_bayar.Illuminate\Validation\Rules\Enum' => 'Pilih metode bayar.',
            'items.required' => 'Pesanan belum berisi produk.',
            'items.array' => 'Pesanan belum berisi produk.',
            'items.min' => 'Pesanan belum berisi produk.',
            'items.*.id_produk.required' => 'Produk tidak valid.',
            'items.*.id_produk.exists' => 'Produk tidak ditemukan atau nonaktif.',
            'items.*.jumlah.required' => 'Jumlah produk wajib diisi.',
            'items.*.jumlah.integer' => 'Jumlah produk harus berupa bilangan bulat.',
            'items.*.jumlah.min' => 'Jumlah produk minimal 1.',
            'catatan.max' => 'Catatan maksimal 255 karakter.',
        ];
    }
}
