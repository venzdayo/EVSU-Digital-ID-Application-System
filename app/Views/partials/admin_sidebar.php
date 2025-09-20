<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= base_url('admin_dashboard') ?>" class="brand-link">
        <img src="<?= base_url('assets/logo.png') ?>" alt="EVSU Logo" class="brand-image img-circle elevation-3">
        <span class="brand-text font-weight-light">EVSU ID System</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                <li class="nav-item">
                    <a href="<?= base_url('admin_dashboard') ?>" class="nav-link <?= uri_string() == 'admin_dashboard' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('admin_pending') ?>" class="nav-link <?= uri_string() == 'admin_pending' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-hourglass-half"></i>
                        <p>Pending Applications</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('admin_applications') ?>" class="nav-link <?= uri_string() == 'admin_applications' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-clipboard-list"></i>
                        <p>Resolved Applications</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('admin_users') ?>" class="nav-link <?= uri_string() == 'admin_users' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-users-cog"></i>
                        <p>User Management</p>
                    </a>
                </li>
                <!-- More links can go here -->
            </ul>
        </nav>
    </div>
</aside>
