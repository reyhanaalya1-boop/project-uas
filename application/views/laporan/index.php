<ul class="nav nav-tabs mb-4" id="laporanTab" role="tablist">
    <li class="nav-item" role="presentation">
        <a class="nav-link <?= $jenis === 'periode' ? 'active' : '' ?>"
           href="<?= site_url('laporan?jenis=periode' . (isset($_GET['tanggal_mulai']) ? '&tanggal_mulai=' . $_GET['tanggal_mulai'] : '') . (isset($_GET['tanggal_selesai']) ? '&tanggal_selesai=' . $_GET['tanggal_selesai'] : '')) ?>">
            <i class="fas fa-calendar-alt"></i> Per Periode
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link <?= $jenis === 'sales' ? 'active' : '' ?>"
           href="<?= site_url('laporan?jenis=sales' . (isset($_GET['tanggal_mulai']) ? '&tanggal_mulai=' . $_GET['tanggal_mulai'] : '') . (isset($_GET['tanggal_selesai']) ? '&tanggal_selesai=' . $_GET['tanggal_selesai'] : '')) ?>">
            <i class="fas fa-user-tie"></i> Per Sales
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link <?= $jenis === 'produk' ? 'active' : '' ?>"
           href="<?= site_url('laporan?jenis=produk' . (isset($_GET['tanggal_mulai']) ? '&tanggal_mulai=' . $_GET['tanggal_mulai'] : '') . (isset($_GET['tanggal_selesai']) ? '&tanggal_selesai=' . $_GET['tanggal_selesai'] : '')) ?>">
            <i class="fas fa-box"></i> Per Produk
        </a>
    </li>
</ul>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 fw-bold text-primary">Filter Laporan</h6>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <input type="hidden" name="jenis" value="<?= $jenis ?>">

            <div class="col-md-3">
                <label class="small mb-1">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="form-control" value="<?= isset($_GET['tanggal_mulai']) ? $_GET['tanggal_mulai'] : '' ?>">
            </div>
            <div class="col-md-3">
                <label class="small mb-1">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="form-control" value="<?= isset($_GET['tanggal_selesai']) ? $_GET['tanggal_selesai'] : '' ?>">
            </div>

            <?php if ($jenis === 'sales') : ?>
            <div class="col-md-3">
                <label class="small mb-1">Sales</label>
                <select name="sales_id" class="form-control">
                    <option value="">Semua Sales</option>
                    <?php foreach ($semuaSales as $s) : ?>
                        <option value="<?= $s->id ?>" <?= isset($_GET['sales_id']) && $_GET['sales_id'] == $s->id ? 'selected' : '' ?>><?= $s->nama ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>

            <?php if ($jenis === 'produk') : ?>
            <div class="col-md-3">
                <label class="small mb-1">Produk</label>
                <select name="produk_id" class="form-control">
                    <option value="">Semua Produk</option>
                    <?php foreach ($semuaProduk as $p) : ?>
                        <option value="<?= $p->id ?>" <?= isset($_GET['produk_id']) && $_GET['produk_id'] == $p->id ? 'selected' : '' ?>><?= $p->nama ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>

            <div class="col-md-3">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filter</button>
                <a href="<?= site_url('laporan?jenis=' . $jenis) ?>" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-primary">
            <?php if ($jenis === 'sales') : ?>Laporan Per Sales
            <?php elseif ($jenis === 'produk') : ?>Laporan Per Produk
            <?php else : ?>Laporan Per Periode<?php endif; ?>
        </h6>
        <div>
            <span class="badge bg-success fs-6 mr-2">
                Total: Rp <?= number_format($totalKeseluruhan ?? $totalPenjualan ?? 0, 0, ',', '.') ?>
            </span>
            <a href="<?= site_url('laporan/pdf?' . http_build_query($_GET)) ?>" class="btn btn-danger btn-sm" target="_blank">
                <i class="fas fa-file-pdf"></i> Export PDF
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <?php if ($jenis === 'sales') : ?>
            <table class="table table-bordered table-hover">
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
                            <td><?= $no++ ?></td>
                            <td><?= isset($d->sales->nama) ? $d->sales->nama : '-' ?></td>
                            <td><?= isset($d->sales->no_telepon) ? $d->sales->no_telepon : '-' ?></td>
                            <td class="text-center"><?= $d->total_order ?> order</td>
                            <td>Rp <?= number_format($d->total_amount, 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($data)) : ?>
                        <tr><td colspan="5" class="text-center">Tidak ada data penjualan</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php elseif ($jenis === 'produk') : ?>
            <table class="table table-bordered table-hover">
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
                            <td><?= $no++ ?></td>
                            <td><?= isset($d->produk->kode) ? $d->produk->kode : '-' ?></td>
                            <td><?= isset($d->produk->nama) ? $d->produk->nama : '-' ?></td>
                            <td class="text-center"><?= $d->total_qty ?> pcs</td>
                            <td>Rp <?= number_format($d->total_revenue, 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($data)) : ?>
                        <tr><td colspan="5" class="text-center">Tidak ada data penjualan</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php else : ?>
            <table class="table table-bordered table-hover">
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
                            <td><?= $no++ ?></td>
                            <td><?= $order->no_order ?></td>
                            <td><?= $order->tanggal ?></td>
                            <td><?= $order->sales_nama ?></td>
                            <td><?= $order->pelanggan_nama ?></td>
                            <td>Rp <?= number_format($order->total, 0, ',', '.') ?></td>
                            <td>
                                <?php if ($order->status === 'draft') : ?>
                                    <span class="badge bg-warning text-dark">Draft</span>
                                <?php elseif ($order->status === 'dikirim') : ?>
                                    <span class="badge bg-primary">Dikirim</span>
                                <?php elseif ($order->status === 'selesai') : ?>
                                    <span class="badge bg-success">Selesai</span>
                                <?php else : ?>
                                    <span class="badge bg-danger">Dibatalkan</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($orders)) : ?>
                        <tr><td colspan="7" class="text-center">Tidak ada data penjualan</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>
</div>
