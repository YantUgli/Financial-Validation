<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Laporan Semua Proyek</title>
    <style>
        header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 100px;
            text-align: center;
        }

        body {
            margin-top: 130px;
            /* beri ruang header */
            margin-bottom: 100px;
            margin-left: 40px;
            margin-right: 40px;
        }   

        header img {
            height: 60px;
            margin-bottom: 5px;
        }

        header h2 {
            margin: 0;
            font-size: 18px;
        }

        header h3 {
            margin: 0;
            font-size: 14px;
            font-weight: normal;
        }

        hr {
            border: 1px solid #000;
            margin: 5px 0 20px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px 8px;
            vertical-align: top;
        }

        th {
            background-color: #f0f0f0;
        }

        .no-border {
            border: none;
            padding: 2px 0;
        }

        .sign {
            margin-top: 40px;
            width: 100%;
            display: flex;
            justify-content: flex-end;
        }

        .sign div {
            text-align: center;
            margin-right: 50px;
        }

        .project-image {
            border: 1px solid #ccc;
            padding: 3px;
            max-width: 300px;
            /* semua gambar seragam */
            max-height: 200px;
            object-fit: cover;
            /* biar proporsional tapi di-crop jika perlu */
            display: block;
            margin-top: 5px;
        }

        footer {
            position: fixed;
            bottom: -40px;
            left: 0;
            right: 0;
            height: 50px;
            text-align: center;
            font-size: 10px;
            border-top: 1px solid #ccc;
            padding-top: 5px;
        }

        h4 {
            margin-bottom: 5px;
            margin-top: 15px;
            font-size: 13px;
            text-decoration: underline;
        }

        p {
            margin: 2px 0 8px 0;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body>

    <!-- HEADER & FOOTER FIXED -->
    <header>
        <img src="{{ public_path('images/logo.png') }}" alt="Logo Perusahaan">
        <h2>PT. Prima Dwimitra</h2>
        <h3>Laporan Detail Proyek</h3>
        <hr>
    </header>

    <footer>
        PT. Prima Dwimitra &bull; Jalan Contoh No. 123 &bull; Jakarta
    </footer>

    <!-- CONTENT -->
    @foreach($projects as $project)
    <div class="project-page">
        <table class="no-border">
            <tr>
                <td class="no-border" style="width: 50%;">
                    <p><strong>Kode Proyek:</strong> {{ $project->kode_proyek }}</p>
                    <p><strong>Nama Proyek:</strong> {{ $project->nama_proyek }}</p>
                    <p><strong>Status:</strong> {{ $project->status_persetujuan }}</p>
                </td>
                <td class="no-border" style="width: 50%;">
                    <p><strong>Nilai Proyek:</strong> Rp {{ number_format($project->nilai_proyek,0,',','.') }}</p>
                    <p><strong>Total Pemakaian:</strong> Rp {{ number_format($project->nilai_diajukan,0,',','.') }}</p>
                </td>
            </tr>
        </table>

        <h4>Deskripsi Proyek</h4>
        <p>{{ $project->deskripsi ?? '-' }}</p>

        <h4>Alamat Proyek</h4>
        <p>{{ $project->alamat_proyek ?? '-' }}</p>

        <h4>Gambar Proyek</h4>
        @if($project->path_gambar)
        <img class="project-image" src="{{ public_path('storage/' . $project->path_gambar) }}" alt="Gambar Proyek">
        @else
        <p>-</p>
        @endif

        <h4>File Pendukung</h4>
        @if($project->path_file)
        <p><a href="{{ public_path('storage/' . $project->path_file) }}" target="_blank">Lihat File</a></p>
        @else
        <p>-</p>
        @endif

        <div class="sign">
            <div>
                <p>Mengetahui,</p>
                <p><strong>Manager Proyek</strong></p>
                <br><br><br>
                <p>____________________</p>
            </div>
        </div>

        @if(!$loop->last)
        <div class="page-break"></div>
        @endif
    </div>
    @endforeach

</body>

</html>