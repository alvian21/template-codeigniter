<script type="text/javascript">
    $(document).ready(function () {
        <?php if (session()->getFlashdata('success')): ?>
                iziToast.success({
                    title: 'Yeay!',
                    message: '<?= session()->getFlashdata('success') ?>',
                    position: 'topCenter'
                });
        <?php endif; ?>
        <?php if (session()->getFlashdata('info')): ?>
                iziToast.info({
                    title: 'Hello!',
                    message: '<?= session()->getFlashdata('info') ?>',
                    position: 'topCenter'
                });
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
                iziToast.error({
                    title: 'Auch!',
                    message: '<?= session()->getFlashdata('error') ?>',
                    position: 'topCenter'
                });
        <?php endif; ?>
        <?php if (session()->getFlashdata('warning')): ?>
                iziToast.warning({
                    title: 'Caution!',
                    message: '<?= session()->getFlashdata('warning') ?>',
                    position: 'topCenter'
                });
        <?php endif; ?>
    });
</script>