<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Parkir</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f1f1f1;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,.1);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .title {
            font-size: 24px;
            font-weight: bold;
        }

        .sub {
            font-size: 14px;
            color: #555;
        }

        hr {
            margin: 20px 0;
            border: 1px solid #ddd;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
        }

        td {
            padding: 10px 5px;
        }

        td.label {
            width: 35%;
            font-weight: bold;
            color: #333;
        }

        .total {
            font-size: 18px;
            font-weight: bold;
            color: #000;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 14px;
            color: #666;
        }

        .btn-print {
            margin-top: 20px;
            text-align: right;
        }

        .btn-print button {
            padding: 10px 18px;
            font-size: 14px;
            border: none;
            background: #ffc107;
            cursor: pointer;
            border-radius: 5px;
        }

        /* ===== PRINT / PDF ===== */
        @media print {
            body {
                background: none;
                padding: 0;
            }

            .container {
                box-shadow: none;
                border-radius: 0;
            }

            .btn-print {
                display: none;
            }
        }
    </style>
</head>
<body onload="print()">

<div class="container">
    <div class="header">
        <div>
            <div class="title">STRUK PARKIR</div>
            <div class="sub">Area {{ $data->area->nama_area }}</div>
        </div>
        <div class="sub">
            {{ now()->format('d M Y H:i') }}
        </div>
    </div>

    <hr>

    <table>
        <tr>
            <td class="label">Nomor Plat</td>
            <td>{{ $data->kendaraan->plat_nomor }}</td>
        </tr>
        <tr>
            <td class="label">Jenis Kendaraan</td>
            <td>{{ $data->kendaraan->jenis_kendaraan }}</td>
        </tr>
        <tr>
            <td class="label">Waktu Masuk</td>
            <td>{{ $data->waktu_masuk }}</td>
        </tr>
        <tr>
            <td class="label">Waktu Keluar</td>
            <td>{{ $data->waktu_keluar }}</td>
        </tr>
        <tr>
            <td class="label">Durasi Parkir</td>
            <td>{{ $data->durasi_jam }} jam</td>
        </tr>
        <tr>
            <td class="label">Status</td>
            <td>{{ $data->status }}</td>
        </tr>
    </table>

    <hr>

    <table>
        <tr class="total">
            <td class="label">Total Biaya</td>
            <td>Rp {{ number_format($data->biaya_total, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="footer">
        Terima kasih telah menggunakan layanan parkir kami 🙏<br>
        Simpan struk ini sebagai bukti pembayaran
    </div>

    <div class="btn-print">
        <button onclick="window.print()">Cetak / Simpan PDF</button>
    </div>
</div>

</body>
</html>
