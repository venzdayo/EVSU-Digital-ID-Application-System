<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?= base_url('dashboard') ?>" class="nav-link">Home</a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <?php if (session()->get('user')) : ?>
            <?php $user = session()->get('user'); ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?= esc($user['first_name'] . ' ' . $user['last_name']) ?>
                        <i class="fas fa-user-circle"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                        <div class="dropdown-item text-center">
                            <img src="<?= base_url($user['picture']) ?>" alt="Profile Picture" class="img-circle elevation-2" width="60">
                            <p class="mt-2 mb-0">
                                <?= esc($user['first_name'] . ' ' . $user['middle_initial'] . '. ' . $user['last_name']) ?><br>
                                <small><?= esc($user['student_id']) ?></small>
                            </p>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a href="<?= base_url('user/edit') ?>" class="dropdown-item">
                            <i class="fas fa-user-edit me-2"></i> Edit Profile
                        </a>
                        <a href="<?= base_url('auth/logout') ?>" class="dropdown-item">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </div>
                </li>
        <?php endif; ?>
    </ul>
</nav>
