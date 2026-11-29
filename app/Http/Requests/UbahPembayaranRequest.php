<?php

namespace App\Http\Requests;

use App\Enums\MetodeBayar;
use App\Enums\StatusTransaksi;
use App\Models\TransaksiPenjualan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UbahPembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $transaksi = $this->route('transaksi');
        if ($transaksi instanceof TransaksiPenjualan && $transaksi->status !== StatusTransaksi::Diproses) {
            return [];
        }

        return [
            'metode_bayar' => ['required', Rule::enum(MetodeBayar::class)],
            'catatan' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'metode_bayar.required' => 'Pilih metode bayar.',
            'metode_bayar.Illuminate\Validation\Rules\Enum' => 'Pilih metode bayar.',
            'catatan.max' => 'Catatan maksimal 255 karakter.',
        ];
    }
}
