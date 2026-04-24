<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        .header {
            width: 100%;
            margin-bottom: 20px;
        }

        .logo {
            width: 80px;
            float: left;
        }

        .judul {
            text-align: center;
            line-height: 1.6;
        }

        hr {
            border: 1px solid black;
            margin-top: 20px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            font-size: 11px;
            text-align: center;
        }

        th {
            background: #e5e7eb;
        }

        .footer {
            margin-top: 50px;
            text-align: right;
        }
    </style>

</head>

<body>


    <div class="header">

        <div class="judul">

            <h2>
                SMK TARUNA BHAKTI DEPOK
            </h2>

            Jl. Raya Pekapuran, RT.02/RW.07, Kelurahan Curug, Kecamatan Cimanggis, Kota Depok, Jawa Barat, Indonesia
            <br>

            SISTEM PENGADUAN SARANA SEKOLAH
        </div>

    </div>


    <hr>


    <h3 align="center">
        LAPORAN HISTORY PENGADUAN SELESAI
    </h3>


    <table>

        <thead>

            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Kelas</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Feedback</th>
                <th>Tanggal</th>
            </tr>

        </thead>


        <tbody>

            @foreach ($data as $i => $h)
                <tr>

                    <td>{{ $i + 1 }}</td>

                    <td>
                        {{ $h->inputLaporan->nis }}
                    </td>

                    <td>
                        {{ $h->inputLaporan->siswa->kelas ?? '-' }}
                    </td>

                    <td>
                        {{ $h->kategori->ket_kategori }}
                    </td>

                    <td>
                        {{ $h->inputLaporan->lokasi }}
                    </td>

                    <td>
                        {{ $h->feedback ?? '-' }}
                    </td>

                    <td>
                        {{ $h->updated_at->format('d/m/Y') }}
                    </td>

                </tr>
            @endforeach

        </tbody>

    </table>



    <div class="footer">

        Depok,
        {{ date('d F Y') }}

        <br><br><br><br>

        Admin Sarpras

    </div>


</body>

</html>
