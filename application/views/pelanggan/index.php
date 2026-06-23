<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-primary">Daftar Pelanggan</h6>
        <a href="<?= site_url('pelanggan/create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Pelanggan
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($pelanggans as $pelanggan) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $pelanggan->nama ?></td>
                            <td><?= $pelanggan->alamat ?? '-' ?></td>
                            <td><?= $pelanggan->telepon ?? '-' ?></td>
                            <td>
                                <a href="<?= site_url('pelanggan/edit/' . $pelanggan->id) ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= site_url('pelanggan/delete/' . $pelanggan->id) ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin hapus pelanggan ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($pelanggans)) : ?>
                        <tr><td colspan="5" class="text-center">Belum ada data pelanggan</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
