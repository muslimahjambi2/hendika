<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Anggota extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'no_kta',
        'user_id',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'foto_anggota',
        'nik',
        'alamat_rumah',
        'kelurahan',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'pekerjaan',
        'pekerjaan_lainnya',
        'jabatan',
        'jabatan_lainnya',
        'pangkat_gol_grade',
        'tmt_awal_tata_usaha',
        'sk_jabatan_terakhir',
        'unit_kerja',
        'instansi',
        'alamat_unit_kerja',
        'kelurahan_unit',
        'kecamatan_unit',
        'kabupaten_unit',
        'provinsi_unit',
    ];

    /**
     * Relasi ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Generate no_kta otomatis
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($anggota) {

            // Tanggal daftar
            $tanggal = now()->format('Ymd');

            // Cari no_kta terbesar yang pernah dibuat
            $last = self::orderBy('no_kta', 'DESC')->first();

            if ($last) {
                // Ambil 6 digit belakang (nomor urut)
                $lastNumber = (int) substr($last->no_kta, -6);
                $nextNumber = $lastNumber + 1;
            } else {
                $nextNumber = 1; // orang pertama daftar
            }

            // Format nomor urut ke 6 digit
            $urut = str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

            // Buat no_kta
            $anggota->no_kta = $tanggal . $urut;
        });
    }
}
