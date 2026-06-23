<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-primary">Daftar Orders</h6>
        <?php if (in_array($this->session->userdata('role'), ['admin', 'sales'])) : ?>
            <a href="<?= site_url('order/create') ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Buat Order Baru
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <div class="table-responsive">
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
                        <th>Aksi</th>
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
                                    <span class="badge bg-primary text-white">Dikirim</span>
                                <?php elseif ($order->status === 'selesai') : ?>
                                    <span class="badge bg-success text-white">Selesai</span>
                                <?php else : ?>
                                    <span class="badge bg-danger text-white">Dibatalkan</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= site_url('order/show/' . $order->id) ?>" class="btn btn-info btn-sm text-white">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($orders)) : ?>
                        <tr><td colspan="8" class="text-center">Belum ada data order</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
