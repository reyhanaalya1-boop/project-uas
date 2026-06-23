<div class="row">
    <?php if ($this->session->userdata('role') === 'admin') : ?>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-dashboard primary shadow h-100 py-3">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Produk</div>
                            <div class="h5 mb-0 fw-bold text-gray-800"><?= $totalProduk ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-dashboard success shadow h-100 py-3">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">Total Pelanggan</div>
                            <div class="h5 mb-0 fw-bold text-gray-800"><?= $totalPelanggan ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-dashboard info shadow h-100 py-3">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">Total Order</div>
                            <div class="h5 mb-0 fw-bold text-gray-800"><?= $totalOrder ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-dashboard warning shadow h-100 py-3">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">Total Sales</div>
                            <div class="h5 mb-0 fw-bold text-gray-800"><?= $totalSales ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-tie fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($this->session->userdata('role') === 'sales') : ?>
        <div class="col-xl-6 col-md-12 mb-4">
            <div class="card card-dashboard info shadow h-100 py-3">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">Order Saya</div>
                            <div class="h5 mb-0 fw-bold text-gray-800"><?= $totalOrder ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6 col-md-12 mb-4">
            <div class="card shadow h-100 py-3">
                <div class="card-body text-center">
                    <a href="<?= site_url('order/create') ?>" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus-circle"></i> Buat Order Baru
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($this->session->userdata('role') === 'manager') : ?>
        <div class="col-xl-6 col-md-12 mb-4">
            <div class="card card-dashboard info shadow h-100 py-3">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">Total Order</div>
                            <div class="h5 mb-0 fw-bold text-gray-800"><?= $totalOrder ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6 col-md-12 mb-4">
            <div class="card card-dashboard success shadow h-100 py-3">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">Total Penjualan</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">Rp <?= number_format($totalPenjualan, 0, ',', '.') ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php if ($this->session->userdata('role') === 'manager') : ?>
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 fw-bold text-primary">Akses Cepat</h6>
                </div>
                <div class="card-body text-center">
                    <a href="<?= site_url('laporan') ?>" class="btn btn-primary">
                        <i class="fas fa-file-alt"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
