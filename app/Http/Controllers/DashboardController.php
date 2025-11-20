<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;



class DashboardController extends Controller
{
    // Dashboard utama
    public function index()
    {
        $user = Auth::user();

        // ambil data anggota milik user yang login
        $anggota = Anggota::where('user_id', $user->id)->first();

        return view('dashboard', compact('anggota'));
    }

    // Fungsi Cetak Kartu Anggota
    public function cetak($id)
    {
        // pastikan user hanya bisa cetak datanya sendiri
        $anggota = Anggota::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('anggota.cetak', compact('anggota'));
    }
	
   public function cetakKartu()
{
    $anggota = Auth::user()->anggota;

    $customPaper = array(0, 0, 242, 153); // ukuran ID Card

    $pdf = PDF::loadView('pdf.kartu', compact('anggota'))
        ->setPaper($customPaper, 'portrait'); 

    return $pdf->stream('kartu-anggota.pdf');
}



}
