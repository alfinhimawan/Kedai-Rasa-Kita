<?php

namespace App\Http\Controllers;

use App\Enums\Peran;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(): View
    {
        return $this->tampilkanHalaman(null);
    }

    public function create(): View
    {
        return $this->tampilkanHalaman(null);
    }

    public function edit(Pengguna $pengguna): View
    {
        return $this->tampilkanHalaman($pengguna);
    }

    public function store(Request $request): RedirectResponse
    {
        // AB-34 & K-29: Email unik, kata sandi wajib min. 8 karakter; tidak boleh menambah akun Admin Sistem baru
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:pengguna,email'],
            'password' => ['required', 'string', 'min:8'],
            'peran' => ['required', Rule::in([
                Peran::Kasir->value,
                Peran::StafDapur->value,
                Peran::StafGudang->value,
                Peran::Manajer->value,
            ])],
            'aktif' => ['nullable', 'boolean'],
        ], [
            'nama.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'peran.required' => 'Peran wajib dipilih.',
            'peran.in' => 'Tidak dapat menambahkan akun dengan peran Admin Sistem baru.',
        ]);

        $pengguna = Pengguna::create([
            'nama' => trim($validated['nama']),
            'email' => strtolower(trim($validated['email'])),
            'password' => $validated['password'],
            'peran' => $validated['peran'],
            'aktif' => $request->boolean('aktif', true),
        ]);

        return redirect()
            ->route('pengguna.index')
            ->with('sukses', "Pengguna {$pengguna->nama} tersimpan.");
    }

    public function update(Request $request, Pengguna $pengguna): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('pengguna', 'email')->ignore($pengguna->id_pengguna, 'id_pengguna'),
            ],
            'password' => ['nullable', 'string', 'min:8'],
            'peran' => ['required', Rule::enum(Peran::class)],
            'aktif' => ['nullable', 'boolean'],
        ], [
            'nama.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'peran.required' => 'Peran wajib dipilih.',
        ]);

        $aktifBaru = $request->boolean('aktif');
        $peranBaru = $validated['peran'];

        // AB-34: Admin tidak bisa menonaktifkan atau mengubah peran akunnya sendiri
        $adminLogin = $request->user();
        if ((int) $adminLogin->id_pengguna === (int) $pengguna->id_pengguna) {
            if (! $aktifBaru || $peranBaru !== $pengguna->peran->value) {
                return back()
                    ->withInput()
                    ->with('galat', 'Anda tidak dapat menonaktifkan atau mengubah peran akun Anda sendiri.')
                    ->withErrors(['peran' => 'Anda tidak dapat menonaktifkan atau mengubah peran akun Anda sendiri.']);
            }
        } elseif ($peranBaru === Peran::Admin->value && $pengguna->peran !== Peran::Admin) {
            // K-29: Pengguna lain tidak dapat diubah perannya menjadi Admin Sistem
            return back()
                ->withInput()
                ->with('galat', 'Peran pengguna lain tidak dapat diubah menjadi Admin Sistem.')
                ->withErrors(['peran' => 'Peran pengguna lain tidak dapat diubah menjadi Admin Sistem.']);
        }

        $dataUpdate = [
            'nama' => trim($validated['nama']),
            'email' => strtolower(trim($validated['email'])),
            'peran' => $peranBaru,
            'aktif' => $aktifBaru,
        ];

        if (! empty($validated['password'])) {
            $dataUpdate['password'] = $validated['password'];
        }

        $pengguna->update($dataUpdate);

        return redirect()
            ->route('pengguna.index')
            ->with('sukses', "Pengguna {$pengguna->nama} diperbarui.");
    }

    private function tampilkanHalaman(?Pengguna $penggunaEdit): View
    {
        $daftarPengguna = Pengguna::orderBy('id_pengguna')->get();

        return view('pengguna.index', [
            'daftarPengguna' => $daftarPengguna,
            'penggunaEdit' => $penggunaEdit,
        ]);
    }
}
