<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 fw-bold text-primary">Form Order Baru</h6>
    </div>
    <div class="card-body">
        <form action="<?= site_url('order/store') ?>" method="POST" id="formOrder">
            <div class="mb-3">
                <label class="small mb-1">Pelanggan</label>
                <select name="pelanggan_id" class="form-control <?= form_error('pelanggan_id') ? 'is-invalid' : '' ?>" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    <?php foreach ($pelanggans as $pelanggan) : ?>
                        <option value="<?= $pelanggan->id ?>" <?= set_value('pelanggan_id') == $pelanggan->id ? 'selected' : '' ?>>
                            <?= $pelanggan->nama ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= form_error('pelanggan_id', '<div class="invalid-feedback">', '</div>') ?>
            </div>

            <hr>
            <h6 class="fw-bold text-primary">Daftar Produk</h6>
            <div class="table-responsive mb-3">
                <table class="table table-bordered" id="tabelProduk">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga Satuan</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr id="barisDefault">
                            <td colspan="5" class="text-center text-muted">Belum ada produk. Klik "Tambah Produk" untuk memulai.</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">TOTAL</th>
                            <th id="totalDisplay">Rp 0</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <button type="button" class="btn btn-success mb-3" id="tambahProdukBtn">
                <i class="fas fa-plus"></i> Tambah Produk
            </button>

            <div class="d-flex justify-content-between">
                <a href="<?= site_url('order') ?>" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Order
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let produkData = <?= json_encode($produks) ?>;
    let barisKe = 0;

    $('#tambahProdukBtn').click(function() {
        $('#barisDefault').hide();

        let options = '<option value="">-- Pilih --</option>';
        produkData.forEach(function(p) {
            options += '<option value="' + p.id + '" data-harga="' + p.harga + '" data-stok="' + p.stok + '">' + p.nama + ' (stok: ' + p.stok + ')</option>';
        });

        let baris = '<tr class="baris-produk">' +
            '<td><select name="produk_id[]" class="form-control produk-select" required>' + options + '</select></td>' +
            '<td class="harga-satuan">Rp 0</td>' +
            '<td><input type="number" name="jumlah[]" class="form-control input-jumlah" min="1" value="1" required></td>' +
            '<td class="subtotal">Rp 0</td>' +
            '<td><button type="button" class="btn btn-danger btn-sm hapus-baris"><i class="fas fa-times"></i></button></td>' +
            '</tr>';

        $('#tabelProduk tbody').append(baris);
        barisKe++;
    });

    $(document).on('change', '.produk-select', function() {
        let selected = $(this).find(':selected');
        let harga = selected.data('harga') || 0;
        let row = $(this).closest('tr');
        row.find('.harga-satuan').text('Rp ' + formatNumber(harga));
        hitungSubtotal(row);
    });

    $(document).on('input', '.input-jumlah', function() {
        let row = $(this).closest('tr');
        hitungSubtotal(row);
    });

    $(document).on('click', '.hapus-baris', function() {
        $(this).closest('tr').remove();
        hitungTotal();
        if ($('.baris-produk').length === 0) {
            $('#barisDefault').show();
        }
    });

    function hitungSubtotal(row) {
        let harga = row.find('.produk-select').find(':selected').data('harga') || 0;
        let jumlah = parseInt(row.find('.input-jumlah').val()) || 0;
        let subtotal = harga * jumlah;
        row.find('.subtotal').text('Rp ' + formatNumber(subtotal));
        hitungTotal();
    }

    function hitungTotal() {
        let total = 0;
        $('.subtotal').each(function() {
            let val = $(this).text().replace('Rp ', '').replace(/\./g, '');
            total += parseInt(val) || 0;
        });
        $('#totalDisplay').text('Rp ' + formatNumber(total));
    }

    function formatNumber(n) {
        return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
</script>
