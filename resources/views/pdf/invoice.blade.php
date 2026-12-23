<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Invoice Penyewaan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #198754;
            padding-bottom: 15px;
        }

        h1 {
            color: #198754;
        }

        .detail {
            margin-top: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        td, th {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #198754;
            color: white;
        }

        .total {
            text-align: right;
            font-size: 16px;
            font-weight: bold;
            margin-top: 20px;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>SEWASEKITAR</h1>
        <h3>INVOICE PENYEWAAN BARANG</h3>

        <p>
            Nomor Invoice:
            INV-{{ $rental->id }}
        </p>

        <p>
            Tanggal:
            {{ $rental->created_at->format('d/m/Y') }}
        </p>
    </div>

    <div class="detail">

        <h3>Informasi Penyewa</h3>

        <p>
            Nama:
            {{ $rental->renter->name }}
        </p>

        <p>
            Email:
            {{ $rental->renter->email }}
        </p>

        <h3>Informasi Barang</h3>

        <table>
            <tr>
                <th>Nama Barang</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Status</th>
            </tr>

            <tr>
                <td>{{ $rental->item->name }}</td>

                <td>
                    {{ $rental->start_date->format('d/m/Y') }}
                </td>

                <td>
                    {{ $rental->end_date->format('d/m/Y') }}
                </td>

                <td>{{ $rental->status }}</td>
            </tr>
        </table>

        <div class="total">
            Total Pembayaran:
            Rp{{ number_format(
                $rental->total_price,
                0,
                ',',
                '.'
            ) }}
        </div>

    </div>

    <div class="footer">
        <p>Terima kasih telah menggunakan SewaSekitar.</p>
        <p>Invoice ini dibuat secara otomatis oleh sistem.</p>
    </div>

</body>
</html>
