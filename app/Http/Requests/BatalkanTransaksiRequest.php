<?php

namespace App\Http\Requests;

use App\Enums\StatusTransaksi;
use App\Models\TransaksiPenjualan;
use Illuminate\Foundation\Http\FormRequest;

class BatalkanTransaksiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('alasan')) {
            $this->merge([
                'alasan' => trim((string) $this->input('alasan')),
            ]);
        }
    }

    public function rules(): array
    {
        // Bila status sudah final, biarkan PembaruanTransaksiService menolak dengan pesan AB-15
        $transaksi = $this->route('transaksi');
        if ($transaksi instanceof TransaksiPenjualan && $transaksi->status !== StatusTransaksi::Diproses) {
            return [];
        }

        // AB-17: Alasan pembatalan wajib diisi (minimal 5 karakter setelah dirapikan)
        return [
            'alasan' => ['required', 'string', 'min:5', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'alasan.required' => 'Alasan pembatalan wajib diisi.',
            'alasan.min' => 'Alasan pembatalan minimal 5 karakter.',
            'alasan.max' => 'Alasan pembatalan maksimal 255 karakter.',
        ];
    }
}
