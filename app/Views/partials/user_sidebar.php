<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= base_url('dashboard') ?>" class="brand-link">
        <img src="<?= base_url('assets/logo.png') ?>" alt="EVSU Logo" class="brand-image img-circle elevation-3">
        <span class="brand-text font-weight-light">EVSU ID System</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                <li class="nav-item">
                    <a href="<?= base_url('dashboard') ?>" class="nav-link <?= uri_string() == 'dashboard' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('apply_id') ?>" class="nav-link <?= uri_string() == 'apply_id' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-file-signature"></i>
                        <p>Apply for ID</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('application_page') ?>" class="nav-link <?= uri_string() == 'application_page' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-id-card"></i>
                        <p>My Application</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('user/edit') ?>" class="nav-link <?= uri_string() == 'user/edit' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-user-edit"></i>
                        <p>Edit Profile</p>
                    </a>
                </li>
                <!-- Add more sidebar links here -->
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
