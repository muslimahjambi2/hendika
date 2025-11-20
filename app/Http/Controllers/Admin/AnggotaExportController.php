<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;                   // ← WAJIB ditambahkan
use App\Models\Anggota;
use Spatie\SimpleExcel\SimpleExcelWriter;


class AnggotaExportController extends Controller
{
    public function export()
{
    $writer = SimpleExcelWriter::streamDownload('data_anggota.xlsx')
        ->addHeader([
            'No KTA',
            'Nama',
            'Email',

            // Data Pribadi
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'Agama',
            'NIK',
            'Foto Anggota',

            // Alamat Rumah
            'Alamat Rumah',
            'Kelurahan',
            'Kecamatan',
            'Kabupaten',
            'Provinsi',

            // Pekerjaan
            'Pekerjaan',
            'Pekerjaan Lainnya',
            'Jabatan',
            'Jabatan Lainnya',
            'Pangkat / Gol Grade',
            'TMT Awal Tata Usaha',
            'SK Jabatan Terakhir',

            // Unit Kerja
            'Unit Kerja',
            'Instansi',
            'Alamat Unit Kerja',
            'Kelurahan Unit',
            'Kecamatan Unit',
            'Kabupaten Unit',
            'Provinsi Unit',
        ]);

    $data = Anggota::with('user')->get();

    foreach ($data as $a) {
        $writer->addRow([
            $a->no_kta,
            $a->user->name ?? '',
            $a->user->email ?? '',

            // Data pribadi
            $a->tempat_lahir,
            $a->tanggal_lahir,
            $a->jenis_kelamin,
            $a->agama,
            $a->nik,
            asset('storage/' . $a->foto_anggota), // URL foto

            // Alamat Rumah
            $a->alamat_rumah,
            $a->kelurahan,
            $a->kecamatan,
            $a->kabupaten,
            $a->provinsi,

            // Pekerjaan
            $a->pekerjaan,
            $a->pekerjaan_lainnya,
            $a->jabatan,
            $a->jabatan_lainnya,
            $a->pangkat_gol_grade,
            $a->tmt_awal_tata_usaha,
            asset('storage/' . $a->sk_jabatan_terakhir), // File SK

            // Unit Kerja
            $a->unit_kerja,
            $a->instansi,
            $a->alamat_unit_kerja,
            $a->kelurahan_unit,
            $a->kecamatan_unit,
            $a->kabupaten_unit,
            $a->provinsi_unit,
        ]);
    }

    return $writer->toBrowser();
}

}
