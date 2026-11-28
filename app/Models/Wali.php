<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wali extends Model
{
    use HasFactory;

    protected $table = 'wali';

    protected $fillable = [
        'nama',
        'hubungan',
        'no_hp',
        'email',
        'alamat',
    ];

    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'wali_id');
    }
}
