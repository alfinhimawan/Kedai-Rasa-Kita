<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KendalaHarian extends Model
{
    protected $table = 'kendala_harian';

    protected $primaryKey = 'id_kendala';

    public $timestamps = false;

    protected $fillable = [
        'id_laporan',
        'uraian',
        'id_artikel',
    ];

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(LaporanHarian::class, 'id_laporan', 'id_laporan');
    }

    public function artikel(): BelongsTo
    {
        return $this->belongsTo(ArtikelPengetahuan::class, 'id_artikel', 'id_artikel');
    }

    public function getRouteKeyName(): string
    {
        return 'id_kendala';
    }
}
