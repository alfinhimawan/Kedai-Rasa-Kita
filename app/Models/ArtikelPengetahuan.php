<?php

namespace App\Models;

use App\Enums\JenisArtikel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArtikelPengetahuan extends Model
{
    protected $table = 'artikel_pengetahuan';

    protected $primaryKey = 'id_artikel';

    public $timestamps = false;

    protected $fillable = [
        'jenis',
        'judul',
        'isi',
        'id_produk',
        'diperbarui_pada',
    ];

    protected function casts(): array
    {
        return [
            'jenis' => JenisArtikel::class,
            'diperbarui_pada' => 'datetime',
        ];
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    public function kendalaHarian(): HasMany
    {
        return $this->hasMany(KendalaHarian::class, 'id_artikel', 'id_artikel');
    }

    public function getRouteKeyName(): string
    {
        return 'id_artikel';
    }
}
