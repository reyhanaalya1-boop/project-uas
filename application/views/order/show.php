<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-primary">Detail Order: <?= $order->no_order ?></h6>
        <a href="<?= site_url('order') ?>" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-4">
                <table class="table table-sm">
                    <tr><td><strong>No. Order</strong></td><td><?= $order->no_order ?></td></tr>
                    <tr><td><strong>Tanggal</strong></td><td><?= $order->tanggal ?></td></tr>
                    <tr><td><strong>Sales</strong></td><td><?= $order->sales_nama ?></td></tr>
                    <tr><td><strong>Pelanggan</strong></td><td><?= $order->pelanggan_nama ?></td></tr>
                    <tr>
                        <td><strong>Status</strong></td>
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
                </table>
            </div>
        </div>

        <h6 class="fw-bold text-primary">Detail Produk</h6>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Produk</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($order->details as $detail) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $detail->produk_nama ?> (<?= $detail->produk_kode ?>)</td>
                            <td>Rp <?= number_format($detail->harga_satuan, 0, ',', '.') ?></td>
                            <td><?= $detail->jumlah ?></td>
                            <td>Rp <?= number_format($detail->subtotal, 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">TOTAL</th>
                        <th>Rp <?= number_format($order->total, 0, ',', '.') ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <?php if (in_array($this->session->userdata('role'), ['admin', 'sales'])) : ?>
            <div class="mt-3">
                <?php if ($order->status === 'draft') : ?>
                    <form action="<?= site_url('order/updateStatus/' . $order->id) ?>" method="POST" class="d-inline">
                        <input type="hidden" name="status" value="dikirim">
                        <button type="submit" class="btn btn-primary"
                                onclick="return confirm('Kirim order ini? Stok akan berkurang.')">
                            <i class="fas fa-truck"></i> Kirim
                        </button>
                    </form>
                    <form action="<?= site_url('order/updateStatus/' . $order->id) ?>" method="POST" class="d-inline">
                        <input type="hidden" name="status" value="dibatalkan">
                        <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Batalkan order ini?')">
                            <i class="fas fa-times"></i> Batalkan
                        </button>
                    </form>
                <?php endif; ?>

                <?php if ($order->status === 'dikirim') : ?>
                    <form action="<?= site_url('order/updateStatus/' . $order->id) ?>" method="POST" class="d-inline">
                        <input type="hidden" name="status" value="selesai">
                        <button type="submit" class="btn btn-success"
                                onclick="return confirm('Selesaikan order ini?')">
                            <i class="fas fa-check"></i> Selesai
                        </button>
                    </form>
                    <form action="<?= site_url('order/updateStatus/' . $order->id) ?>" method="POST" class="d-inline">
                        <input type="hidden" name="status" value="dibatalkan">
                        <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Batalkan order ini? Stok akan dikembalikan.')">
                            <i class="fas fa-undo"></i> Batalkan (Kembalikan Stok)
                        </button>
                    </form>
                <?php endif; ?>

                <?php if ($order->status === 'selesai') : ?>
                    <form action="<?= site_url('order/updateStatus/' . $order->id) ?>" method="POST" class="d-inline">
                        <input type="hidden" name="status" value="dibatalkan">
                        <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Batalkan order ini? Stok akan dikembalikan.')">
                            <i class="fas fa-undo"></i> Batalkan (Kembalikan Stok)
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
