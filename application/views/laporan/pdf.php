<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h1 { text-align: center; margin-bottom: 5px; }
        .subtitle { text-align: center; color: #666; font-size: 11px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #4e73df; color: #fff; padding: 8px; text-align: left; font-size: 11px; }
        td { padding: 6px 8px; border: 1px solid #ddd; }
        tr:nth-child(even) { background: #f8f9fc; }
        .total { text-align: right; font-weight: bold; margin-top: 15px; font-size: 14px; }
        .text-center { text-align: center; }
        .footer { text-align: center; margin-top: 30px; font-size: 10px; color: #858796; }
    </style>
</head>
<body>
    <?php if ($jenis === 'sales') : ?>
        <h1>LAPORAN PENJUALAN PER SALES</h1>
    <?php elseif ($jenis === 'produk') : ?>
        <h1>LAPORAN PENJUALAN PER PRODUK</h1>
    <?php else : ?>
        <h1>LAPORAN PENJUALAN PER PERIODE</h1>
    <?php endif; ?>

    <p class="subtitle">
        Periode: <?= isset($_GET['tanggal_mulai']) ? $_GET['tanggal_mulai'] : 'Semua' ?> - <?= isset($_GET['tanggal_selesai']) ? $_GET['tanggal_selesai'] : 'Semua' ?>
    </p>

    <?php if ($jenis === 'sales') : ?>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Sales</th>
                <th>No. Telepon</th>
                <th>Total Order</th>
                <th>Total Penjualan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($data as $d) : ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= isset($d->sales->nama) ? $d->sales->nama : '-' ?></td>
                    <td><?= isset($d->sales->no_telepon) ? $d->sales->no_telepon : '-' ?></td>
                    <td class="text-center"><?= $d->total_order ?> order</td>
                    <td>Rp <?= number_format($d->total_amount, 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($data)) : ?>
                <tr><td colspan="5" class="text-center">Tidak ada data</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="total">
        Total Keseluruhan: Rp <?= number_format($totalKeseluruhan, 0, ',', '.') ?>
    </div>

    <?php elseif ($jenis === 'produk') : ?>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Produk</th>
                <th>Total Terjual</th>
                <th>Total Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($data as $d) : ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= isset($d->produk->kode) ? $d->produk->kode : '-' ?></td>
                    <td><?= isset($d->produk->nama) ? $d->produk->nama : '-' ?></td>
                    <td class="text-center"><?= $d->total_qty ?> pcs</td>
                    <td>Rp <?= number_format($d->total_revenue, 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($data)) : ?>
                <tr><td colspan="5" class="text-center">Tidak ada data</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="total">
        Total Pendapatan: Rp <?= number_format($totalKeseluruhan, 0, ',', '.') ?>
    </div>

    <?php else : ?>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. Order</th>
                <th>Tanggal</th>
                <th>Sales</th>
                <th>Pelanggan</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($orders as $order) : ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= $order->no_order ?></td>
                    <td><?= $order->tanggal ?></td>
                    <td><?= $order->sales_nama ?></td>
                    <td><?= $order->pelanggan_nama ?></td>
                    <td>Rp <?= number_format($order->total, 0, ',', '.') ?></td>
                    <td><?= ucfirst($order->status) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($orders)) : ?>
                <tr><td colspan="7" class="text-center">Tidak ada data</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="total">
        Total Penjualan (Selesai): Rp <?= number_format($totalPenjualan, 0, ',', '.') ?>
    </div>
    <?php endif; ?>

    <div class="footer">
        Dicetak pada: <?= date('d-m-Y H:i') ?> | Sistem Sales Order
    </div>
</body>
</html>
