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
            <i class="fa-solid fa-users me-2"></i> User Management
        </h5>
        <a href="<?= base_url('users/new') ?>" class="btn btn-primary btn-sm px-3 shadow-sm rounded-pill">
            <i class="fa-solid fa-plus me-1"></i> Add User
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle" id="table-2">
                <thead class="table-light">
                    <tr>
                        <th width="80" class="ps-4">ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th width="150" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users) && is_array($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td class="ps-4 fw-medium text-muted">#<?= esc($user['id']) ?></td>
                                <td class="fw-medium text-dark"><?= esc($user['name']) ?></td>
                                <td><a href="mailto:<?= esc($user['email']) ?>"
                                        class="text-decoration-none"><?= esc($user['email']) ?></a></td>
                                <td>
                                    <span class="badge bg-info bg-opacity-10 text-white border border-info rounded-pill px-3">
                                        <?= esc($user['role_name'] ?? 'Role ' . $user['role_id']) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('users/edit/' . $user['id']) ?>"
                                        class="btn btn-primary btn-action mr-1" title="Edit">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <form id="delete-form-<?= $user['id'] ?>"
                                        action="<?= base_url('users/delete/' . $user['id']) ?>" method="post" class="d-inline">
                                        <?= csrf_field() ?>
                                        <button type="button" class="btn btn-danger btn-action"
                                            data-confirm="Realy?|Do you want to continue?"
                                            data-confirm-yes="$('#delete-form-<?= $user['id'] ?>').submit();" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-user-xmark mb-3 fs-3 d-block text-secondary"></i>
                                No users found in the database.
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
    $(document).ready(function() {
        $("#table-2").dataTable({
            "columnDefs": [{
                "sortable": false,
                "targets": [4]
            }]
        });
    });
</script>
<?= $this->endSection() ?>