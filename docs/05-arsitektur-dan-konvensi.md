# 05 — Arsitektur dan Konvensi

## 1. Gambaran

Monolit modular dengan pola **MVC Laravel**, ditambah lapisan **Service** untuk logika bisnis yang menyentuh banyak tabel (penjualan, pembaruan status, stok). Controller tipis: menerima request, memanggil service, mengembalikan view/redirect.

```
Browser ──► routes/web.php ──► Middleware (auth, peran) ──► Controller
                                                            │
                                   FormRequest (validasi) ◄─┤
                                                            ▼
                                                  Service (aturan bisnis,
                                                  DB::transaction, lockForUpdate)
                                                            │
                                                            ▼
                                                   Model (Eloquent) ──► MySQL
                                                            │
Controller ◄────────────────────────────────────────────────┘
   └──► View Blade (layouts + components) ──► Browser
```

## 2. Persiapan proyek (Mac + DBngin)

```bash
# Prasyarat: PHP ≥ 8.3, Composer, Node.js ≥ 20, DBngin (MySQL berjalan di 3306)
composer create-project laravel/laravel kedai-rasa-kita
cd kedai-rasa-kita
# buat database kedai_rasa_kita di DBeaver (utf8mb4_unicode_ci), lalu isi .env (lihat 03-database.md)
npm install
php artisan migrate:fresh --seed
composer run dev        # menjalankan server Laravel + Vite sekaligus
```

Bila `composer run dev` tidak tersedia: jalankan `php artisan serve` dan `npm run dev` di dua terminal. Buka http://127.0.0.1:8000.

## 3. Struktur folder

```
app/
├── Console/Commands/AturStok.php              # php artisan stok:atur
├── Enums/
│   ├── Peran.php                              # admin, manajer, kasir, staf_gudang, staf_dapur
│   ├── StatusTransaksi.php                    # diproses, selesai, dibatalkan
│   ├── JenisLayanan.php
│   ├── MetodeBayar.php
│   ├── JenisMutasi.php
│   └── Satuan.php
├── Exceptions/StokTidakCukupException.php     # membawa daftar bahan yang kurang
├── Http/
│   ├── Controllers/
│   │   ├── Auth/LoginController.php
│   │   ├── TransaksiController.php            # create, store, index, show
│   │   ├── PembaruanTransaksiController.php   # ubahPembayaran, selesai, batal
│   │   ├── DapurController.php
│   │   └── StokController.php
│   ├── Middleware/CekPeran.php                # alias 'peran'
│   └── Requests/
│       ├── SimpanTransaksiRequest.php
│       ├── UbahPembayaranRequest.php
│       └── BatalkanTransaksiRequest.php
├── Models/
│   ├── Pengguna.php  KategoriProduk.php  Produk.php  Pemasok.php  BahanBaku.php  ResepBahan.php
│   ├── TransaksiPenjualan.php  DetailPenjualan.php  LogStatusTransaksi.php  MutasiStok.php
│   └── DokumenPembelian.php  DetailPembelian.php  LaporanHarian.php  KendalaHarian.php  ArtikelPengetahuan.php
├── Policies/TransaksiPolicy.php               # view, ubahPembayaran, selesai, batal
├── Services/
│   ├── PenjualanService.php                   # simpan transaksi (AB-01..AB-14)
│   ├── PembaruanTransaksiService.php          # selesai, ubah bayar, batal (AB-15..AB-20)
│   ├── StokService.php                        # hitung kebutuhan, kurangi/kembalikan, ketersediaan produk
│   └── PenomoranTransaksi.php                 # TRX-YYYYMMDD-NNNN
└── Support/Format.php                         # rupiah(), jumlah(), tanggalWaktu(), label enum
database/
├── migrations/                                # 15 tabel, urutan di 03-database.md
└── seeders/                                   # 6 seeder data master + DatabaseSeeder
resources/
├── css/app.css                                # Tailwind + token warna (10-desain-antarmuka.md)
├── js/transaksi-baru.js                       # keranjang, total pratinjau, filter produk
└── views/
    ├── layouts/app.blade.php                  # topbar + sidebar + konten
    ├── layouts/tamu.blade.php                 # untuk login
    ├── components/                            # badge-status, tombol, kartu, menu-item, flash, ...
    ├── auth/masuk.blade.php
    ├── transaksi/{create,index,show}.blade.php
    ├── dapur/index.blade.php
    ├── stok/index.blade.php
    └── errors/403.blade.php
routes/web.php
```

## 4. Konvensi penamaan

| Hal | Konvensi | Contoh |
|---|---|---|
| Tabel, kolom | snake_case Indonesia, sesuai ERD | `transaksi_penjualan.nomor_transaksi` |
| Model | PascalCase tunggal Indonesia | `TransaksiPenjualan` |
| Controller | PascalCase + `Controller` | `TransaksiController` |
| Service | PascalCase + `Service` | `PenjualanService` |
| Metode | camelCase Indonesia | `simpan()`, `tandaiSelesai()`, `batalkan()` |
| Rute | titik, Indonesia | `transaksi.store`, `stok.show` |
| View | folder per fitur | `transaksi/show.blade.php` |
| Enum | PHP backed enum, nilai = nilai di database | `StatusTransaksi::Diproses->value === 'diproses'` |
| Komentar | Bahasa Indonesia, sebut kode aturan | `// AB-06: kebutuhan bahan dijumlahkan per bahan` |

## 5. Pola kode yang wajib

### 5.1 Model dengan PK dan tabel khusus
```php
class TransaksiPenjualan extends Model
{
    protected $table = 'transaksi_penjualan';
    protected $primaryKey = 'id_transaksi';
    public $timestamps = false;
    protected $fillable = ['nomor_transaksi','waktu_transaksi','id_kasir','jenis_layanan','metode_bayar','status','catatan'];
    protected function casts(): array
    {
        return [
            'waktu_transaksi' => 'datetime',
            'status' => StatusTransaksi::class,
            'jenis_layanan' => JenisLayanan::class,
            'metode_bayar' => MetodeBayar::class,
        ];
    }
    public function kasir()   { return $this->belongsTo(Pengguna::class, 'id_kasir', 'id_pengguna'); }
    public function detail()  { return $this->hasMany(DetailPenjualan::class, 'id_transaksi', 'id_transaksi'); }
    public function logStatus(){ return $this->hasMany(LogStatusTransaksi::class, 'id_transaksi', 'id_transaksi'); }
    public function getRouteKeyName(): string { return 'id_transaksi'; }
}
```
Selalu tulis nama kunci asing dan kunci lokal secara eksplisit di setiap relasi.

### 5.2 Model `Pengguna` untuk autentikasi
```php
class Pengguna extends Authenticatable
{
    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';
    public $timestamps = false;
    protected $rememberTokenName = null;   // tabel tidak punya remember_token
    protected $hidden = ['password'];
    protected function casts(): array { return ['password' => 'hashed', 'aktif' => 'boolean', 'peran' => Peran::class]; }
}
```
`config/auth.php` → `'providers' => ['users' => ['driver' => 'eloquent', 'model' => App\Models\Pengguna::class]]`.

### 5.3 Middleware peran
Daftarkan alias di `bootstrap/app.php`:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias(['peran' => \App\Http\Middleware\CekPeran::class]);
})
```
Pemakaian: `Route::middleware(['auth', 'peran:kasir,manajer,admin'])->group(...)`. Bila peran tidak cocok: `abort(403)`.

### 5.4 Service dengan transaksi database
```php
public function simpan(Pengguna $kasir, array $data): TransaksiPenjualan
{
    return DB::transaction(function () use ($kasir, $data) {
        $items = $this->gabungItem($data['items']);                 // AB-01
        $produk = Produk::with('resep')->whereIn('id_produk', array_keys($items))
                    ->where('aktif', true)->get()->keyBy('id_produk'); // AB-03
        $kebutuhan = $this->stok->hitungKebutuhan($produk, $items); // AB-06: [id_bahan => jumlah]
        $bahan = BahanBaku::whereIn('id_bahan', array_keys($kebutuhan))
                    ->lockForUpdate()->get()->keyBy('id_bahan');     // AB-11
        $this->stok->pastikanCukup($bahan, $kebutuhan);             // AB-07: lempar StokTidakCukupException
        $nomor = $this->penomoran->berikutnya(now());               // AB-12, AB-13
        // ... buat transaksi, detail (harga dari $produk), log awal, mutasi + kurangi stok (AB-10)
    });
}
```
Controller menangkap `StokTidakCukupException` dan mengembalikan ke form dengan pesan AB-08.

### 5.5 Tanggal simulasi
Laporan memakai tanggal simulasi **Sabtu, 28 November 2026**. Tambahkan pengaturan opsional di `.env`:
```env
TANGGAL_SIMULASI=2026-11-28
```
Bila terisi, di `AppServiceProvider::boot()` tetapkan tanggal "sekarang" ke tanggal itu dengan jam dan menit sesungguhnya:
```php
if ($tgl = config('app.tanggal_simulasi')) {
    Carbon::setTestNow(Carbon::parse($tgl)->setTimeFrom(Carbon::now()));
}
```
(`config/app.php` → `'tanggal_simulasi' => env('TANGGAL_SIMULASI')`.) Dengan begitu nomor transaksi menjadi `TRX-20261128-…` dan tangkapan layar cocok dengan laporan. Kosongkan untuk memakai tanggal asli.

## 6. Hal yang tidak boleh

- Menghitung total atau harga dari data browser.
- Mengubah `stok_saat_ini` tanpa menulis `mutasi_stok` (atau sebaliknya).
- Memakai `Model::unguard()`, `DB::statement` mentah untuk logika bisnis, atau query tanpa binding.
- Menambah paket Composer/NPM tanpa alasan dan tanpa memberi tahu pengguna.
- Mengganti nama tabel/kolom ke bahasa Inggris.

## 7. Git

- Repositori GitHub (diminta dosen untuk Tahap 2). Commit per langkah di `07-rencana-implementasi.md`, pesan berbahasa Indonesia: `feat: form input penjualan dengan validasi stok`, `fix: ...`, `docs: ...`.
- `.env` tidak di-commit; sediakan `.env.example` berisi konfigurasi di `03-database.md`.
- Sertakan `README.md` berisi cara instalasi (bagian 2) dan daftar akun uji.
