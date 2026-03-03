<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger" role="alert">
        <?= is_array(session()->getFlashdata('errors')) ? implode('<br>', session()->getFlashdata('errors')) : session()->getFlashdata('errors') ?>
    </div>
<?php endif; ?>

<?php foreach (['success', 'danger', 'info', 'warning'] as $message): ?>
    <?php if (session()->getFlashdata('alert-' . $message)): ?>
        <div class="alert alert-<?= $message ?> alert-has-icon alert-dismissible show fade">
            <button class="close" data-dismiss="alert"><span>&times;</span></button>
            <?php if ($message == 'success'): ?>
                <div class="alert-icon"><i class="icon fas fa-check"></i></div>
            <?php elseif ($message == 'danger'): ?>
                <div class="alert-icon"><i class="icon fas fa-ban"></i></div>
            <?php elseif ($message == 'warning'): ?>
                <div class="alert-icon"><i class="icon fas fa-exclamation-triangle"></i></div>
            <?php elseif ($message == 'info'): ?>
                <div class="alert-icon"><i class="icon fas fa-info"></i></div>
            <?php endif; ?>
            <div class="alert-body">
                <?= session()->getFlashdata('alert-' . $message) ?>
            </div>
        </div>
    <?php endif; ?>
<?php endforeach; ?>