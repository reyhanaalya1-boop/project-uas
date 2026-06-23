<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 fw-bold text-primary">Edit Sales Person</h6>
    </div>
    <div class="card-body">
        <form action="<?= site_url('sales/update/' . $sale->id) ?>" method="POST">
            <div class="mb-3">
                <label class="small mb-1">Nama Sales</label>
                <input type="text" name="nama" class="form-control <?= form_error('nama') ? 'is-invalid' : '' ?>"
                       value="<?= set_value('nama', $sale->nama) ?>" required>
                <?= form_error('nama', '<div class="invalid-feedback">', '</div>') ?>
            </div>
            <div class="mb-3">
                <label class="small mb-1">No. Telepon</label>
                <input type="text" name="no_telepon" class="form-control <?= form_error('no_telepon') ? 'is-invalid' : '' ?>"
                       value="<?= set_value('no_telepon', $sale->no_telepon) ?>">
                <?= form_error('no_telepon', '<div class="invalid-feedback">', '</div>') ?>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
            <a href="<?= site_url('sales') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
