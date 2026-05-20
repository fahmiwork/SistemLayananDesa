<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Berkelakuan Baik</title>
    <style>
        @page {
            size: a4 portrait;
            margin: 1.5cm 2cm 1.5cm 2cm;
        }
        body {
            font-family: "Times New Roman", Times, serif;
            color: #000000;
            margin: 0;
            padding: 0;
            line-height: 1.5;
            font-size: 12pt;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 4px double #000000; 
            padding-bottom: 10px;
            margin-bottom: 25px;
        }
        .logo-cell {
            width: 15%;
            vertical-align: middle;
            text-align: left;
            padding-left: 5px;
        }
        .text-cell {
            width: 85%;
            text-align: center;
            vertical-align: middle;
            padding-right: 65px; /* Penyeimbang agar teks benar-benar di tengah kertas */
        }
        .logo-img {
            width: 85px;
            height: auto;
            display: block;
        }
        .header-title-1 {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.3;
            margin: 0;
        }
        .header-title-2 {
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.3;
            margin: 0;
        }
        .header-title-3 {
            font-size: 18pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.4;
            margin: 0;
            letter-spacing: 0.5px;
        }
        .header-subtitle {
            font-size: 10.5pt;
            font-style: italic;
            margin-top: 5px;
            font-weight: normal;
        }
        .document-title-container {
            text-align: center;
            margin-bottom: 25px;
        }
        .document-title {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
            margin: 0;
        }
        .document-number {
            font-size: 11pt;
            margin-top: 2px;
        }
        .content-paragraph {
            text-align: justify;
            text-indent: 45px;
            margin-top: 0;
            margin-bottom: 12px;
        }
        .data-table {
            width: 90%;
            margin: 15px auto;
            border-collapse: collapse;
        }
        .data-table td {
            padding: 4px 0;
            vertical-align: top;
        }
        .label-column {
            width: 30%;
        }
        .colon-column {
            width: 5%;
            text-align: center;
        }
        .value-column {
            width: 65%;
        }
        .signature-container {
            margin-top: 30px;
            width: 100%;
        }
        .signature-table {
            width: 100%;
            border-collapse: collapse;
        }
        .signature-table td {
            width: 50%;
        }
        .signature-box {
            text-align: center;
            float: right;
            width: 250px;
        }
        /* Style khusus QR Code / TTD Gambar agar pas ditengah pembatas nama */
       .qrcode-img {
            width: 90px;
            height: auto;
            /* Ubah ke inline-block agar dia patuh pada 'text-align: center' milik signature-box */
            display: inline-block; 
            vertical-align: middle;
            margin: 10px 0; /* Jarak 10px atas-bawah, 0 untuk kiri-kanan */
        }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td class="logo-cell">
                <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('asset/image/logo_desa.png'))) }}" class="logo-img" alt="Logo">
            </td>
            <td class="text-cell">
                <div class="header-title-1">Pemerintah Kabupaten Aceh Besar</div>
                <div class="header-title-2">Kecamatan Ingin Jaya</div>
                <div class="header-title-3">Gampong Lamdaya</div>
                <div class="header-subtitle">Alamat: Jl. Lubuk - Seuneulop Kode Pos: 23371</div>
            </td>
        </tr>
    </table>

    <div class="document-title-container">
        <div class="document-title">Surat Pengantar Desa</div>
        <div class="document-number">Nomor: {{ $nomor_surat }}</div>
    </div>

    <p class="content-paragraph">
        Keuchik Gampong Lamdaya Kecamatan Ingin Jaya Kabupaten Aceh Besar Provinsi Aceh dengan ini menerangkan bahwa:
    </p>

    <table class="data-table">
        <tr>
            <td class="label-column">Nama</td>
            <td class="colon-column">:</td>
            <td class="value-column"><strong>{{ $nama }}</strong></td>
        </tr>
        <tr>
            <td class="label-column">Tempat / Tgl. Lahir</td>
            <td class="colon-column">:</td>
            <td class="value-column">{{ $tempat_lahir }}, {{ $tanggal_lahir }}</td>
        </tr>
        <tr>
            <td class="label-column">Jenis Kelamin</td>
            <td class="colon-column">:</td>
            <td class="value-column">{{ $jenis_kelamin }}</td>
        </tr>
        <tr>
            <td class="label-column">Pekerjaan</td>
            <td class="colon-column">:</td>
            <td class="value-column">{{ $pekerjaan }}</td>
        </tr>
        <tr>
            <td class="label-column">Agama</td>
            <td class="colon-column">:</td>
            <td class="value-column">{{ $agama }}</td>
        </tr>
        <tr>
            <td class="label-column">Alamat</td>
            <td class="colon-column">:</td>
            <td class="value-column">{{ $alamat }}</td>
        </tr>
    </table>

    <p class="content-paragraph">
        Benar yang namanya tersebut di atas adalah penduduk Gampong Lamdaya Kecamatan Ingin Jaya Kabupaten Aceh Besar dan yang bersangkutan berkelakuan baik, juga tidak pernah terlibat dalam suatu organisasi terlarang atau tindakan kriminal.
    </p>

    <p class="content-paragraph">
        Surat Keterangan ini kami keluarkan untuk Keperluan pengurusan <strong>"{{ $nama_layanan }}"</strong>.
    </p>

    <p class="content-paragraph">
        Demikian surat keterangan ini dibuat dengan sebenar-benarnya untuk dapat dipergunakan seperlunya.
    </p>

    <div class="signature-container">
        <table class="signature-table">
            <tr>
                <td></td>
                <td>
                    <div class="signature-box">
                        Lamdaya, {{ $tanggal_cetak }}<br>
                        Keuchik Gampong Lamdaya<br>
                        
                        <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('asset/image/ttd.png'))) }}" class="qrcode-img" alt="QR TTD">
                       <br>
                        ( <strong><u>Imran Abdullah</u></strong> )
                    </div>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>