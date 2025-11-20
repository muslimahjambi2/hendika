<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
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
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tidak perlu isi ulang semua, cukup contoh satu dua field jika rollback diperlukan
            $table->string('nik', 20)->nullable();
        });
    }
};
