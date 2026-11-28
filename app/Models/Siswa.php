<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $fillable = [
        'nis',
        'nisn',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tgl_lahir',
        'agama',
        'alamat',
        'tgl_masuk',
        'wali_id',
        'jenjang',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tgl_lahir' => 'date',
            'tgl_masuk' => 'date',
        ];
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', 'aktif');
    }

    public function scopeJenjang(Builder $query, string $jenjang): Builder
    {
        return $query->where('jenjang', $jenjang);
    }

    public function wali(): BelongsTo
    {
        return $this->belongsTo(Wali::class, 'wali_id');
    }

    public function siswaKelas(): HasMany
    {
        return $this->hasMany(SiswaKelas::class, 'siswa_id');
    }

    public function kelasAktif(): HasOneThrough
    {
        return $this->hasOneThrough(
            Kelas::class,
            SiswaKelas::class,
            'siswa_id',
            'id',
            'id',
            'kelas_id'
        )->where('siswa_kelas.tahun_ajaran_id', function ($query) {
            $query->select('id')->from('tahun_ajaran')->where('aktif', true)->limit(1);
        });
    }
}
