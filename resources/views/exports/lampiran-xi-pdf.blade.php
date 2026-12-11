<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lampiran XI Penjabaran APBD {{ $tahun }}</title>
    <style>
        @page {
            margin: 15mm 12mm;
        }
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 8.5pt;
            color: #000;
            line-height: 1.3;
        }
        .header-title {
            text-align: center;
            font-weight: bold;
            font-size: 9pt;
            margin-bottom: 10px;
            line-height: 1.4;
        }
        .sub-title {
            font-size: 8.5pt;
            margin-bottom: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: -1px;
        }
        th, td {
            border: 1px solid #000;
            padding: 3px 5px;
            vertical-align: top;
            word-wrap: break-word;
        }
        th {
            text-align: center;
            font-weight: bold;
            background-color: #f8fafc;
        }
        .col-no { width: 6%; }
        .col-nama { width: 26%; }
        .col-alamat { width: 18%; }
        .col-bentuk { width: 32%; }
        .col-jumlah { width: 18%; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .opd-row td {
            font-weight: bold;
            background-color: #f1f5f9;
        }
        .sub-row td {
            font-weight: bold;
        }
        .sub-row td.amount {
            font-weight: normal;
        }
    </style>
</head>
<body>
    <div class="header-title">
        KABUPATEN SRAGEN<br>
        DAFTAR NAMA PENERIMA, ALAMAT DAN BESARAN<br>
        ALOKASI BELANJA BARANG UNTUK DIJUAL/DISERAHKAN<br>
        TAHUN ANGGARAN {{ $tahun }}
    </div>

    <div class="sub-title">Belanja Barang untuk Dijual/ Diserahkan</div>

    <table>
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th class="col-nama">Nama Penerima</th>
                <th class="col-alamat">Alamat Penerima</th>
                <th class="col-bentuk">Bentuk</th>
                <th class="col-jumlah">Jumlah (Rp)</th>
            </tr>
        </thead>
    </table>

    @foreach ($opds as $opdGroup)
        <table>
            <tbody>
                <tr class="opd-row">
                    <td class="col-no"></td>
                    <td colspan="2" style="width: 44%;">{{ $opdGroup['opd'] }}</td>
                    <td class="col-bentuk"></td>
                    <td class="col-jumlah"></td>
                </tr>
                @foreach ($opdGroup['sub_kegiatans'] as $sub)
                    <tr class="sub-row">
                        <td class="col-no"></td>
                        <td colspan="2" style="width: 44%;">Sub Kegiatan : {{ $sub['sub_kegiatan_nama'] }}</td>
                        <td class="col-bentuk"></td>
                        <td class="col-jumlah text-right amount">{{ number_format($sub['total'], 0, ',', '.') }}</td>
                    </tr>
                    @foreach ($sub['items'] as $idx => $item)
                        <tr>
                            <td class="col-no text-right">{{ $idx + 1 }}</td>
                            <td class="col-nama"></td>
                            <td class="col-alamat"></td>
                            <td class="col-bentuk text-left">{{ $item['bentuk'] }}</td>
                            <td class="col-jumlah text-right">{{ number_format($item['jumlah'], 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    @endforeach
</body>
</html>
