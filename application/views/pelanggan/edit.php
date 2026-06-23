<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 fw-bold text-primary">Edit Pelanggan</h6>
    </div>
    <div class="card-body">
        <form action="<?= site_url('pelanggan/update/' . $pelanggan->id) ?>" method="POST">
            <div class="mb-3">
                <label class="small mb-1">Nama Pelanggan</label>
                <input type="text" name="nama" class="form-control <?= form_error('nama') ? 'is-invalid' : '' ?>"
                       value="<?= set_value('nama', $pelanggan->nama) ?>" required>
                <?= form_error('nama', '<div class="invalid-feedback">', '</div>') ?>
            </div>
            <div class="mb-3">
                <label class="small mb-1">Alamat</label>
                <textarea name="alamat" class="form-control <?= form_error('alamat') ? 'is-invalid' : '' ?>" rows="3"><?= set_value('alamat', $pelanggan->alamat) ?></textarea>
                <?= form_error('alamat', '<div class="invalid-feedback">', '</div>') ?>
            </div>
            <div class="mb-3">
                <label class="small mb-1">Telepon</label>
                <input type="text" name="telepon" class="form-control <?= form_error('telepon') ? 'is-invalid' : '' ?>"
                       value="<?= set_value('telepon', $pelanggan->telepon) ?>">
                <?= form_error('telepon', '<div class="invalid-feedback">', '</div>') ?>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
            <a href="<?= site_url('pelanggan') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
