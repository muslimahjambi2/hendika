<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // === Data Pribadi ===
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable();
            $table->enum('agama', [
                'Islam',
                'Kristen Protestan',
                'Katolik',
                'Hindu',
                'Buddha',
                'Konghucu',
                'Kepercayaan terhadap Tuhan YME'
            ])->nullable();
            $table->string('foto_anggota')->nullable(); // path foto (jpg/jpeg)
            $table->string('nik', 20)->nullable();
            $table->text('alamat_rumah')->nullable();
            $table->string('kelurahan')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kabupaten')->nullable();
            $table->string('provinsi')->nullable();

            // === Pekerjaan & Jabatan ===
            $table->enum('pekerjaan', [
                'PNS',
                'PPPK',
                'PPPK Paruh Waktu',
                'Lainnya'
            ])->default('Lainnya');
            $table->string('pekerjaan_lainnya')->nullable();

            $table->enum('jabatan', [
                'Kasubbag Tata Usaha / Kepala Tata Usaha',
                'Penata Layanan Operasional',
                'Pengelola Layanan Operasional',
                'Staf Administrasi',
                'Operator Layanan Operasional',
                'Layanan Khusus',
                'Lainnya'
            ])->default('Lainnya');
            $table->string('jabatan_lainnya')->nullable();

            $table->string('pangkat_gol_grade')->nullable();
            $table->date('tmt_awal_tata_usaha')->nullable();
            $table->string('sk_jabatan_terakhir')->nullable(); // path PDF SK Jabatan
            $table->string('unit_kerja')->nullable();
            $table->string('instansi')->nullable();

            // === Alamat Unit Kerja ===
            $table->text('alamat_unit_kerja')->nullable();
            $table->string('kelurahan_unit')->nullable();
            $table->string('kecamatan_unit')->nullable();
            $table->string('kabupaten_unit')->nullable();
            $table->string('provinsi_unit')->nullable();
        });
    }

    public function down(): void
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
};
