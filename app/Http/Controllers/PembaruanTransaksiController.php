<?php

namespace App\Http\Controllers;

use App\Enums\Peran;
use App\Http\Requests\BatalkanTransaksiRequest;
use App\Http\Requests\UbahPembayaranRequest;
use App\Models\TransaksiPenjualan;
use App\Services\PembaruanTransaksiService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PembaruanTransaksiController extends Controller
{
    public function ubahPembayaran(
        UbahPembayaranRequest $request,
        TransaksiPenjualan $transaksi,
        PembaruanTransaksiService $service
    ): RedirectResponse {
        Gate::authorize('ubahPembayaran', $transaksi);

        try {
            $service->ubahPembayaran($transaksi, $request->validated());

            return redirect()
                ->route('transaksi.show', $transaksi)
                ->with('sukses', 'Metode bayar dan catatan diperbarui.');
        } catch (DomainException $e) {
            return back()
                ->with('galat', $e->getMessage())
                ->withErrors(['status' => $e->getMessage()]);
        }
    }

    public function selesai(
        Request $request,
        TransaksiPenjualan $transaksi,
        PembaruanTransaksiService $service
    ): RedirectResponse {
        Gate::authorize('selesai', $transaksi);

        try {
            $service->tandaiSelesai($transaksi, $request->user());

            if ($request->user()->peran === Peran::StafDapur) {
                return redirect()
                    ->route('dapur.index')
                    ->with('sukses', 'Status transaksi diubah menjadi Selesai.');
            }

            return redirect()
                ->route('transaksi.show', $transaksi)
                ->with('sukses', 'Status transaksi diubah menjadi Selesai.');
        } catch (DomainException $e) {
            return back()
                ->with('galat', $e->getMessage())
                ->withErrors(['status' => $e->getMessage()]);
        }
    }

    public function batal(
        BatalkanTransaksiRequest $request,
        TransaksiPenjualan $transaksi,
        PembaruanTransaksiService $service
    ): RedirectResponse {
        Gate::authorize('batal', $transaksi);

        try {
            $service->batalkan(
                $transaksi,
                $request->user(),
                (string) $request->input('alasan', '')
            );

            return redirect()
                ->route('transaksi.show', $transaksi)
                ->with('sukses', 'Transaksi dibatalkan. Stok bahan telah dikembalikan.');
        } catch (DomainException $e) {
            return back()
                ->withInput()
                ->with('galat', $e->getMessage())
                ->withErrors(['alasan' => $e->getMessage()]);
        }
    }
}
