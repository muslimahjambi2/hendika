<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AnggotaRegisterController extends Controller
{
	
	public function index()
    {
        // ambil semua anggota beserta relasi user
        $anggota = Anggota::with('user')->get();

        // atau gunakan paginate buat data besar:
        // $anggota = Anggota::with('user')->paginate(50);

        return view('dashboard', compact('anggota'));
        // atau: return view('dashboard', ['anggota' => $anggota]);
    }

    public function create()
    {
        return view('anggota.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            // === Validasi akun ===
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/'
            ],

            // === Data pribadi ===
            'nik' => 'nullable|string|max:20|unique:anggotas,nik',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|string',
            'agama' => 'nullable|string',
            'alamat_rumah' => 'nullable|string',
            'provinsi' => 'nullable|string',
            'kabupaten' => 'nullable|string',
            'kecamatan' => 'nullable|string',
            'kelurahan' => 'nullable|string',

            // === Data pekerjaan ===
            'pekerjaan' => 'nullable|string',
            'pekerjaan_lainnya' => 'nullable|string',
            'jabatan' => 'nullable|string',
            'jabatan_lainnya' => 'nullable|string',
            'pangkat' => 'nullable|string',
            'tmt_tu' => 'nullable|date',
            'unit_kerja' => 'nullable|string',
            'instansi' => 'nullable|string',
            'alamat_unit_kerja' => 'nullable|string',
            'provinsi_unit' => 'nullable|string',
            'kabupaten_unit' => 'nullable|string',
            'kecamatan_unit' => 'nullable|string',
            'kelurahan_unit' => 'nullable|string',

            // === Upload ===
            'foto_anggota' => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
            'sk_jabatan_terakhir' => 'nullable|mimes:pdf|max:1024',
        ], [
            // === Pesan error custom ===
            'email.unique' => 'Email telah terdaftar.',
            'nik.unique' => 'NIK sudah terdaftar.',
            'password.regex' => 'Password harus mengandung huruf dan angka.',
        ]);

        // Simpan user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'status' => 'Tidak Aktif',
        ]);

        // Upload file
        $fotoPath = $request->file('foto_anggota')?->store('uploads/foto', 'public');
        $skPath = $request->file('sk_jabatan_terakhir')?->store('uploads/sk', 'public');

        // Simpan data anggota
        Anggota::create([
            'user_id' => $user->id,
            'tempat_lahir' => $validated['tempat_lahir'] ?? null,
            'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
            'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
            'agama' => $validated['agama'] ?? null,
            'nik' => $validated['nik'] ?? null,
            'alamat_rumah' => $validated['alamat_rumah'] ?? null,
            'provinsi' => $validated['provinsi'] ?? null,
            'kabupaten' => $validated['kabupaten'] ?? null,
            'kecamatan' => $validated['kecamatan'] ?? null,
            'kelurahan' => $validated['kelurahan'] ?? null,
            'foto_anggota' => $fotoPath,
            'pekerjaan' => $validated['pekerjaan'] ?? null,
            'pekerjaan_lainnya' => $validated['pekerjaan_lainnya'] ?? null,
            'jabatan' => $validated['jabatan'] ?? null,
            'jabatan_lainnya' => $validated['jabatan_lainnya'] ?? null,
            'pangkat_gol_grade' => $validated['pangkat'] ?? null,
            'tmt_awal_tata_usaha' => $validated['tmt_tu'] ?? null,
            'sk_jabatan_terakhir' => $skPath,
            'unit_kerja' => $validated['unit_kerja'] ?? null,
            'instansi' => $validated['instansi'] ?? null,
            'alamat_unit_kerja' => $validated['alamat_unit_kerja'] ?? null,
            'provinsi_unit' => $validated['provinsi_unit'] ?? null,
            'kabupaten_unit' => $validated['kabupaten_unit'] ?? null,
            'kecamatan_unit' => $validated['kecamatan_unit'] ?? null,
            'kelurahan_unit' => $validated['kelurahan_unit'] ?? null,
        ]);

        return redirect()->route('register.success');
    }
}
