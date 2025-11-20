<!DOCTYPE html>
<html>
<head>
    <style>
        @page { 
            size: 816px 1056px; 
            margin: 0;
        }

        body {
            margin: 0;
            padding: 0;
            width: 816px;
            height: 1056px;
            position: relative;
            font-family: sans-serif;
            background: #fff;
        }

        .card {
            width: 324px;
            height: 204px;
            position: absolute;
            border: 1px solid #000;
            overflow: hidden;
        }

        #card-front {
            left: 20px;
            top: 20px;
        }

        #card-back {
            left: 370px;
            top: 20px;
        }

        .bg {
            position: absolute;
            width: 100%;
            height: 100%;
            left: 0;
            top: 0;
            z-index: -1;
        }

        .container {
            padding: 8px 10px;
            font-size: 9px;
            position: relative;
            height: 100%;
        }

        .header-box {
            width: 100%;
            display: table;
            border: 0px solid #000;
            padding: 1px;
            margin-bottom: 3px;
        }

        .header-left {
            width: 55px;
            display: table-cell;
            vertical-align: middle;
            text-align: center;
        }

        .header-right {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
            font-weight: bold;
            font-size: 10px;
            padding-left: 5px;
        }

        .photo-box {
            width: 55px;
            height: 70px;
            border: 1px solid black;
            margin-top: 6px; /* turun sedikit */
			margin-left: 6px; /* tengah sedikit */

        }

        .identity-table td {
            padding: 1px 4px;
            font-size: 9px;
        }

        /* Masa berlaku kiri bawah */
        .masa-berlaku {
        position: absolute;
        left: 10px;
        bottom: 25px;
        font-size: 8px;
        color: #fff;
        font-weight: bold; /* OPSIONAL */
}


        /* Tanda tangan kanan bawah */
        .signature-block {
            position: absolute;
            right: 10px;
            bottom: 23px;
            width: 150px;
            text-align: center;
            font-size: 8px;
        }
    </style>
</head>

<body>

    <!-- ===================== KARTU DEPAN ===================== -->
    <div class="card" id="card-front">
        <img src="{{ public_path('images/bg_depan.png') }}" class="bg">

        <div class="container">

            <!-- HEADER DALAM 1 BOX (2 KOLOM) -->
            <div class="header-box">
                <div class="header-left">
                    <img src="{{ public_path('images/logo.png') }}" width="40">
                </div>
                <div class="header-right">
                    KARTU TANDA ANGGOTA<br>
                    ASOSIASI TENAGA ADMINISTRASI SEKOLAH<br>
                    (ATAS) INDONESIA
                </div>
            </div>
            <hr style=" border:0; border-bottom:1px solid #000; margin: 2px 0 8px 0;">
            <!-- FOTO & DATA ANGGOTA -->
<table width="100%">
    <tr>
        <td width="28%" style="vertical-align: top;">
            <div class="photo-box" style="margin-top: 1px;">
                @if($anggota->foto_anggota)
                    <img src="{{ public_path('storage/'.$anggota->foto_anggota) }}"
                         style="width:100%; height:100%; object-fit:cover;">
                @endif
            </div>
        </td>

        <td style="vertical-align: top;">

            <!-- IDENTITAS FORMAT 3 KOLOM (LABEL + ':' TANPA JARAK) -->
            <table class="identity-table" style="margin-top: 1px; margin-left: -3px; border-collapse: collapse;">
                
                <tr>
                    <td style="white-space: nowrap;">No. KTA</td>
                    <td style="padding: 0 2px 0 0;">:</td>
                    <td>{{ $anggota->no_kta }}</td>
                </tr>

                <tr>
                    <td style="white-space: nowrap;">Nama</td>
                    <td style="padding: 0 2px 0 0;">:</td>
                    <td><b>{{ \Illuminate\Support\Str::title($anggota->user->name) }}</b></td>
                </tr>

                <tr>
                    <td style="white-space: nowrap;">Unit Kerja</td>
                    <td style="padding: 0 2px 0 0;">:</td>
                    <td>{{ $anggota->unit_kerja }}</td>
                </tr>

            </table>
        </td>
    </tr>
</table>

            <!-- MASA BERLAKU DI KIRI BAWAH -->
            <div class="masa-berlaku">
                Berlaku s/d {{ \Carbon\Carbon::parse($anggota->user->masa_aktif)->translatedFormat('d F Y') }}
            </div>

            <!-- BLOK TANDA TANGAN DI KANAN BAWAH -->
            <!-- BLOK TANDA TANGAN DI KANAN BAWAH -->
<div class="signature-block">
    Jakarta, {{ date('d F Y') }}<br>
    Ketua<br>
    
    <!-- GAMBAR BARCODE / TTD -->
    <img src="{{ public_path('images/barcode_ttd.png') }}" 
         style="width: 35px; height: 35px; margin-top: 5px; margin-bottom: 3px;">

    <br>
    <b>Sufri Helmi Tanjung, S. Pd. M. Pd</b>
</div>

        </div>
    </div>


    <!-- ===================== KARTU BELAKANG ===================== -->
    <div class="card" id="card-back">
        <img src="{{ public_path('images/bg_belakang.png') }}" class="bg">
    </div>

</body>
</html>
