<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php if (session()->has('message')): ?>
    <div class="alert alert-success alert-dismissible show fade">
        <div class="alert-body">
            <button class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
            <?= esc(session('message')) ?>
        </div>
    </div>
<?php endif; ?>

<?php if (session()->has('error')): ?>
    <div class="alert alert-danger alert-dismissible show fade">
        <div class="alert-body">
            <button class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
            <?= esc(session('error')) ?>
        </div>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 text-primary fw-bold">
            <i class="fa-solid fa-user-shield me-2"></i> Role Management
        </h5>
        <a href="<?= base_url('roles/new') ?>" class="btn btn-primary btn-sm px-3 shadow-sm rounded-pill">
            <i class="fa-solid fa-plus me-1"></i> Add Role
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle" id="table-1">
                <thead class="table-light">
                    <tr>
                        <th width="80" class="ps-4">ID</th>
                        <th>Role Name</th>
                        <th width="150" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($roles) && is_array($roles)): ?>
                        <?php foreach ($roles as $role): ?>
                            <tr>
                                <td class="ps-4 fw-medium text-muted">#
                                    <?= esc($role['id']) ?>
                                </td>
                                <td class="fw-medium text-dark">
                                    <?= esc($role['name']) ?>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('roles/edit/' . $role['id']) ?>"
                                        class="btn btn-primary btn-action mr-1" title="Edit">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <form id="delete-form-<?= $role['id'] ?>"
                                        action="<?= base_url('roles/delete/' . $role['id']) ?>" method="post" class="d-inline">
                                        <?= csrf_field() ?>
                                        <button type="button" class="btn btn-danger btn-action"
                                            data-confirm="Realy?|Do you want to continue?"
                                            data-confirm-yes="$('#delete-form-<?= $role['id'] ?>').submit();" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-folder-open mb-3 fs-3 d-block text-secondary"></i>
                                No roles found in the database.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
    $(document).ready(function () {
        $("#table-1").dataTable({
            "columnDefs": [{
                "sortable": false,
                "targets": [2]
            }]
        });
    });
</script>
<?= $this->endSection() ?>