<?php

namespace App\Policies;

use App\Enums\Peran;
use App\Models\Pengguna;
use App\Models\TransaksiPenjualan;

class TransaksiPolicy
{
    // AB-25: Kasir hanya boleh melihat transaksinya sendiri; Manajer dan Admin boleh melihat semua
    public function view(Pengguna $pengguna, TransaksiPenjualan $transaksi): bool
    {
        if (in_array($pengguna->peran, [Peran::Manajer, Peran::Admin], true)) {
            return true;
        }

        if ($pengguna->peran === Peran::Kasir) {
            return (int) $transaksi->id_kasir === (int) $pengguna->id_pengguna;
        }

        return false;
    }

    // Order slip boleh dilihat oleh kasir pemilik transaksi, staf_dapur, manajer, dan admin
    public function viewOrderSlip(Pengguna $pengguna, TransaksiPenjualan $transaksi): bool
    {
        if (in_array($pengguna->peran, [Peran::StafDapur, Peran::Manajer, Peran::Admin], true)) {
            return true;
        }

        if ($pengguna->peran === Peran::Kasir) {
            return (int) $transaksi->id_kasir === (int) $pengguna->id_pengguna;
        }

        return false;
    }

    // AB-20, AB-25: Hanya kasir pemilik transaksi yang boleh mengubah metode bayar dan catatan
    public function ubahPembayaran(Pengguna $pengguna, TransaksiPenjualan $transaksi): bool
    {
        return $pengguna->peran === Peran::Kasir
            && (int) $transaksi->id_kasir === (int) $pengguna->id_pengguna;
    }

    // AB-15, AB-25: Kasir pemilik transaksi atau Staf Dapur boleh menandai selesai
    public function selesai(Pengguna $pengguna, TransaksiPenjualan $transaksi): bool
    {
        if ($pengguna->peran === Peran::StafDapur) {
            return true;
        }

        return $pengguna->peran === Peran::Kasir
            && (int) $transaksi->id_kasir === (int) $pengguna->id_pengguna;
    }

    // AB-15, AB-25: Kasir pemilik transaksi atau Manajer boleh membatalkan transaksi
    public function batal(Pengguna $pengguna, TransaksiPenjualan $transaksi): bool
    {
        if ($pengguna->peran === Peran::Manajer) {
            return true;
        }

        return $pengguna->peran === Peran::Kasir
            && (int) $transaksi->id_kasir === (int) $pengguna->id_pengguna;
    }
}
