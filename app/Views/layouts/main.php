<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title><?= esc($title ?? 'CodeIgniter 4 App') ?> &dash; CI App</title>
    <?= csrf_meta() ?>

    <!-- General CSS Files -->
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/modules/fontawesome/css/all.css') ?>">

    <!-- CSS Libraries -->
    <link rel="stylesheet" href="<?= base_url('assets/modules/izitoast/css/iziToast.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/modules/datatables/datatables.min.css') ?>">
    <link rel="stylesheet"
        href="<?= base_url('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/modules/select2/dist/css/select2.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/modules/nestable/css/nestable.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/modules/summernote/summernote-bs4.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/modules/bootstrap-daterangepicker/daterangepicker.css') ?>">

    <!-- Template CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/components.css') ?>">

    <!-- Custom Style Section -->
    <?= $this->renderSection('styles') ?>
</head>

<body>
    <div id="app">
        <div class="main-wrapper">
            <div class="navbar-bg"></div>
            <nav class="navbar navbar-expand-lg main-navbar">
                <?= $this->include('layouts/include/topnav') ?>
            </nav>
            <div class="main-sidebar sidebar-style-2">
                <?= $this->include('layouts/include/sidebar') ?>
            </div>

            <!-- Main Content -->
            <div class="main-content">
                <section class="section">
                    <div class="section-header">
                        <h1><?= esc($title ?? 'Dashboard') ?></h1>
                    </div>

                    <div class="section-body">
                        <?= $this->include('layouts/include/alert') ?>
                        <?= $this->renderSection('content') ?>
                    </div>
                </section>
            </div>

            <footer class="main-footer">
                <?= $this->include('layouts/include/footer') ?>
            </footer>
        </div>
    </div>

    <!-- General JS Scripts -->
    <script src="<?= base_url('assets/modules/jquery.min.js') ?>"></script>
    <script src="<?= base_url('assets/modules/popper.js') ?>"></script>
    <script src="<?= base_url('assets/modules/tooltip.js') ?>"></script>
    <script src="<?= base_url('assets/modules/bootstrap/js/bootstrap.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/jquery.nicescroll.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/moment.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/stisla.js') ?>"></script>

    <!-- JS Libraies -->
    <script src="<?= base_url('assets/modules/datatables/datatables.min.js') ?>"></script>
    <script
        src="<?= base_url('assets/modules/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') ?>"></script>
    <script src="<?= base_url('assets/modules/izitoast/js/iziToast.min.js') ?>"></script>
    <script src="<?= base_url('assets/modules/select2/dist/js/select2.min.js') ?>"></script>
    <script src="<?= base_url('assets/modules/nestable/js/jquery.nestable.js') ?>"></script>
    <script src="<?= base_url('assets/modules/summernote/summernote-bs4.js') ?>"></script>
    <script src="<?= base_url('assets/modules/bootstrap-daterangepicker/daterangepicker.js') ?>"></script>
    <script src="<?= base_url('assets/js/sweetalert.min.js') ?>"></script>

    <!-- Template JS File -->
    <script src="<?= base_url('assets/js/scripts.js') ?>"></script>

    <!-- Custom JS Section -->
    <?= $this->include('layouts/include/toastr') ?>
    <?= $this->renderSection('scripts') ?>
</body>

</html>