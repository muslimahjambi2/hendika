<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Models\User;


class AnggotaController extends Controller
{
    public function index()
    {
        return view('admin.anggotas.index');
    }

public function data(Request $request)
{
    if ($request->ajax()) {

        $data = Anggota::join('users', 'users.id', '=', 'anggotas.user_id')
            ->select(
                'anggotas.*',
                'users.id as uid',      // <- alias aman
				'users.masa_aktif',
                'users.name',
                'users.email',
                'users.status'
            )
            ->latest('anggotas.id');

        return DataTables::of($data)
            ->addIndexColumn()

            ->addColumn('user_id', fn($row) => $row->uid) // untuk bulk update
            ->addColumn('nama', fn($row) => $row->name)
            ->addColumn('email', fn($row) => $row->email)
            ->addColumn('status', fn($row) => $row->status ?? 'Tidak Aktif')

            ->addColumn('aksi', function ($row) {
               return '
               <button data-id="' . $row->id . '" class="btn btn-sm btn-primary btn-detail">
                     Detail
              </button>
               ';
               })
 

            ->rawColumns(['aksi'])

            ->filter(function ($query) use ($request) {
                $status = $request->input('columns.5.search.value');
                if (!empty($status)) {
                    $query->where('users.status', $status);
                }
            })

            ->make(true);
    }
}

public function detail($id)
{
    $anggota = Anggota::with('user')->findOrFail($id);

    // Jika pekerjaan = lainnya
    $pekerjaan = $anggota->pekerjaan === 'lainnya'
        ? $anggota->pekerjaan_lainnya
        : $anggota->pekerjaan;

    // Jika jabatan = lainnya
    $jabatan = $anggota->jabatan === 'lainnya'
        ? $anggota->jabatan_lainnya
        : $anggota->jabatan;
   
    return response()->json([
	    'no_kta_user'           => $anggota->no_kta,
        'nama_user'             => optional($anggota->user)->name,
        'email_user'            => optional($anggota->user)->email,

        'tempat_lahir'          => $anggota->tempat_lahir,
        'tanggal_lahir'         => $anggota->tanggal_lahir,
        'jenis_kelamin'         => $anggota->jenis_kelamin,
        'agama'                 => $anggota->agama,

        'nik'                   => $anggota->nik,
        'alamat_rumah'          => $anggota->alamat_rumah,
        'kelurahan'             => $anggota->kelurahan,
        'kecamatan'             => $anggota->kecamatan,
        'kabupaten'             => $anggota->kabupaten,
        'provinsi'              => $anggota->provinsi,

        'pekerjaan'             => $pekerjaan,
        'jabatan'               => $jabatan,
        'pangkat_gol_grade'     => $anggota->pangkat_gol_grade,
        'tmt_awal_tata_usaha'   => $anggota->tmt_awal_tata_usaha,

        'unit_kerja'            => $anggota->unit_kerja,
        'instansi'              => $anggota->instansi,
        'alamat_unit_kerja'     => $anggota->alamat_unit_kerja,
        'kelurahan_unit'        => $anggota->kelurahan_unit,
        'kecamatan_unit'        => $anggota->kecamatan_unit,
        'kabupaten_unit'        => $anggota->kabupaten_unit,
        'provinsi_unit'         => $anggota->provinsi_unit,

        // FILES
        'foto_anggota'          => $anggota->foto_anggota 
                                    ? asset('storage/' . $anggota->foto_anggota)
                                    : null,

        'sk_jabatan_terakhir'   => $anggota->sk_jabatan_terakhir
                                    ? asset('storage/' . $anggota->sk_jabatan_terakhir)
                                    : null,
    ]);
}



    
	public function bulkStatus(Request $request)
{
    $ids = $request->ids; // <= ini harus ada
    $status = $request->status;

    if (!$ids || count($ids) === 0) {
        return response()->json(['message' => 'Tidak ada ID diterima'], 422);
    }

    User::whereIn('id', $ids)->update([
        'status' => $status
    ]);

    return response()->json(['message' => 'Status berhasil diperbarui']);
}

   
}
