<aside id="sidebar-wrapper">
    <div class="sidebar-brand">
        <a href="/">CI App</a>
    </div>
    <div class="sidebar-brand sidebar-brand-sm">
        <a href="/">CI</a>
    </div>
    <ul class="sidebar-menu">
        <li class="menu-header">Dashboard</li>
        <li class="<?= (url_is('dashboard*') ? 'active' : '') ?>">
            <a class="nav-link" href="/dashboard">
                <i class="fas fa-columns"></i> <span>Dashboard</span>
            </a>
        </li>

        <?php if (session()->get('role_id') == 1): // Admin Menu ?>
            <li class="menu-header">Management</li>
            <li class="<?= (url_is('users*') ? 'active' : '') ?>">
                <a class="nav-link" href="/users">
                    <i class="fas fa-users"></i> <span>Users</span>
                </a>
            </li>
            <li class="<?= (url_is('roles*') ? 'active' : '') ?>">
                <a class="nav-link" href="/roles">
                    <i class="fas fa-user-shield"></i> <span>Roles</span>
                </a>
            </li>
        <?php endif; ?>
    </ul>
</aside>