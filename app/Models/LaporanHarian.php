<?php

namespace App\Models;

use App\Enums\StatusLaporan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id_laporan
 * @property \Illuminate\Support\Carbon $tanggal
 * @property int $id_pembuat
 * @property StatusLaporan $status
 * @property int|null $id_peninjau
 * @property string|null $tindak_lanjut
 */
class LaporanHarian extends Model
{
    protected $table = 'laporan_harian';

    protected $primaryKey = 'id_laporan';

    public $timestamps = false;

    protected $fillable = [
        'tanggal',
        'id_pembuat',
        'status',
        'id_peninjau',
        'tindak_lanjut',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'status' => StatusLaporan::class,
        ];
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pembuat', 'id_pengguna');
    }

    public function peninjau(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_peninjau', 'id_pengguna');
    }

    public function kendala(): HasMany
    {
        return $this->hasMany(KendalaHarian::class, 'id_laporan', 'id_laporan');
    }

    public function getRouteKeyName(): string
    {
        return 'id_laporan';
    }
}
