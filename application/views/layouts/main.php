<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= isset($title) ? $title . ' - ' : '' ?>Sistem Sales Order</title>

    <link href="<?= base_url('assets/theme/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="<?= base_url('assets/theme/css/sb-admin-2.min.css') ?>" rel="stylesheet">
    <script src="<?= base_url('assets/theme/vendor/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('assets/theme/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/theme/vendor/jquery-easing/jquery.easing.min.js') ?>"></script>
    <script src="<?= base_url('assets/theme/js/sb-admin-2.min.js') ?>"></script>
    <style>
        .card-dashboard.primary { border-left: 4px solid #4e73df; }
        .card-dashboard.success { border-left: 4px solid #1cc88a; }
        .card-dashboard.info { border-left: 4px solid #36b9cc; }
        .card-dashboard.warning { border-left: 4px solid #f6c23e; }
        .fw-bold { font-weight: 700 !important; }
    </style>
</head>
<body id="page-top">
    <div id="wrapper">
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url('dashboard') ?>">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Sales Order</div>
            </a>

            <hr class="sidebar-divider my-0">

            <li class="nav-item <?= $this->uri->segment(1) == 'dashboard' ? 'active' : '' ?>">
                <a class="nav-link" href="<?= site_url('dashboard') ?>">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <hr class="sidebar-divider">
            <div class="sidebar-heading">Master Data</div>

            <?php if ($this->session->userdata('role') === 'admin') : ?>
                <li class="nav-item <?= $this->uri->segment(1) == 'produk' ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= site_url('produk') ?>">
                        <i class="fas fa-fw fa-box"></i>
                        <span>Produk</span>
                    </a>
                </li>
                <li class="nav-item <?= $this->uri->segment(1) == 'pelanggan' ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= site_url('pelanggan') ?>">
                        <i class="fas fa-fw fa-users"></i>
                        <span>Pelanggan</span>
                    </a>
                </li>
                <li class="nav-item <?= $this->uri->segment(1) == 'sales' ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= site_url('sales') ?>">
                        <i class="fas fa-fw fa-user-tie"></i>
                        <span>Sales Person</span>
                    </a>
                </li>
            <?php endif; ?>

            <hr class="sidebar-divider">
            <div class="sidebar-heading">Transaksi</div>

            <?php if (in_array($this->session->userdata('role'), ['admin', 'sales'])) : ?>
                <li class="nav-item <?= $this->uri->segment(1) == 'order' && $this->uri->segment(2) == 'create' ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= site_url('order/create') ?>">
                        <i class="fas fa-fw fa-plus-circle"></i>
                        <span>Buat Order</span>
                    </a>
                </li>
            <?php endif; ?>

            <li class="nav-item <?= $this->uri->segment(1) == 'order' ? 'active' : '' ?>">
                <a class="nav-link" href="<?= site_url('order') ?>">
                    <i class="fas fa-fw fa-shopping-cart"></i>
                    <span>Orders</span>
                </a>
            </li>

            <?php if ($this->session->userdata('role') === 'manager') : ?>
                <hr class="sidebar-divider">
                <div class="sidebar-heading">Laporan</div>
                <li class="nav-item <?= $this->uri->segment(1) == 'laporan' ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= site_url('laporan') ?>">
                        <i class="fas fa-fw fa-file-alt"></i>
                        <span>Laporan</span>
                    </a>
                </li>
            <?php endif; ?>

            <hr class="sidebar-divider d-none d-md-block">

            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <span class="h5 mb-0 text-gray-800"><?= isset($title) ? $title : '' ?></span>

                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= $this->session->userdata('name') ?></span>
                                <span class="badge badge-primary"><?= $this->session->userdata('role') ?></span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                 aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                                <form id="logout-form" action="<?= site_url('auth/logout') ?>" method="POST" class="d-none"></form>
                            </div>
                        </li>
                    </ul>
                </nav>

                <div class="container-fluid">
                    <?php if ($this->session->flashdata('success')) : ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle mr-1"></i> <?= $this->session->flashdata('success') ?>
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('error')) : ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle mr-1"></i> <?= $this->session->flashdata('error') ?>
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    <?php endif; ?>
