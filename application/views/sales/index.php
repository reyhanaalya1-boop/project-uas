<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-primary">Daftar Sales Person</h6>
        <a href="<?= site_url('sales/create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Sales
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>No. Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($sales as $s) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $s->nama ?></td>
                            <td><?= $s->no_telepon ?? '-' ?></td>
                            <td>
                                <a href="<?= site_url('sales/edit/' . $s->id) ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= site_url('sales/delete/' . $s->id) ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin hapus sales ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($sales)) : ?>
                        <tr><td colspan="4" class="text-center">Belum ada data sales</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
