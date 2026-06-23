<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-primary">Daftar Produk</h6>
        <a href="<?= site_url('produk/create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Produk
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($produks as $produk) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $produk->kode ?></td>
                            <td><?= $produk->nama ?></td>
                            <td>Rp <?= number_format($produk->harga, 0, ',', '.') ?></td>
                            <td><?= $produk->stok ?></td>
                            <td>
                                <a href="<?= site_url('produk/edit/' . $produk->id) ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= site_url('produk/delete/' . $produk->id) ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin hapus produk ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($produks)) : ?>
                        <tr><td colspan="6" class="text-center">Belum ada data produk</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
