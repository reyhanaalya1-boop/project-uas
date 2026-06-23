<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 fw-bold text-primary">Edit Produk</h6>
    </div>
    <div class="card-body">
        <form action="<?= site_url('produk/update/' . $produk->id) ?>" method="POST">
            <div class="mb-3">
                <label class="small mb-1">Kode Produk</label>
                <input type="text" name="kode" class="form-control <?= form_error('kode') ? 'is-invalid' : '' ?>"
                       value="<?= set_value('kode', $produk->kode) ?>" required>
                <?= form_error('kode', '<div class="invalid-feedback">', '</div>') ?>
            </div>
            <div class="mb-3">
                <label class="small mb-1">Nama Produk</label>
                <input type="text" name="nama" class="form-control <?= form_error('nama') ? 'is-invalid' : '' ?>"
                       value="<?= set_value('nama', $produk->nama) ?>" required>
                <?= form_error('nama', '<div class="invalid-feedback">', '</div>') ?>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="small mb-1">Harga</label>
                    <input type="number" name="harga" class="form-control <?= form_error('harga') ? 'is-invalid' : '' ?>"
                           value="<?= set_value('harga', $produk->harga) ?>" required>
                    <?= form_error('harga', '<div class="invalid-feedback">', '</div>') ?>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="small mb-1">Stok</label>
                    <input type="number" name="stok" class="form-control <?= form_error('stok') ? 'is-invalid' : '' ?>"
                           value="<?= set_value('stok', $produk->stok) ?>" required>
                    <?= form_error('stok', '<div class="invalid-feedback">', '</div>') ?>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
            <a href="<?= site_url('produk') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
