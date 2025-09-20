<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EVSU ID Application System</title>
    <link rel="icon" type="image/x-icon" href="<?= base_url('assets/logo.png') ?>">
    <link rel="stylesheet" href="<?= base_url('scss/custom.css') ?>">

    <style>
        /* Force footer to the bottom */
        html, body {
            height: 100%;
            margin: 0;
        }
        .wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100%;
        }
        .content {
            flex: 1;
        }
    </style>
</head>
<body style="background-image: url('<?= base_url('assets/campus.jpg') ?>');">

<div class="wrapper">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-primary py-3">
        <div class="container-fluid">
            <a class="navbar-brand text-white h1" href="">
                <img src="<?= base_url('assets/logo.png') ?>" alt="EVSU Logo" height="40" class="me-2">
                EVSU ID Application System
            </a>

            <!-- Navbar buttons -->
            <div class="d-flex">
            <?php if (session()->get('user')) : ?>
                <?php $user = session()->get('user'); ?>
                <div class="d-flex">
                    <!-- Dropdown Button (User's Name) -->
                    <div class="dropdown">
                        <button class="btn text-light dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <?= $user['first_name'] . ' ' . $user['last_name']; ?>
                        </button>
                        <ul class="dropdown-menu p-3" aria-labelledby="userDropdown">
                            <!-- Profile Picture -->
                            <li class="text-center">
                                <img src="<?= base_url($user['picture']); ?>" alt="Profile Picture" class="rounded-circle" width="80" height="80">
                            </li>
                            <!-- Full Name -->
                            <li class="text-center mt-2">
                                <strong><?= $user['first_name'] . ' ' . $user['middle_initial'] . '. ' . $user['last_name']; ?></strong>
                            </li>
                            <!-- Student ID -->
                            <li class="text-center">
                                <small><?= $user['student_id']; ?></small>
                            </li>
                            <hr>
                            <!-- Edit Profile Link -->
                            <li>
                                <a class="dropdown-item" href="<?= base_url('profile/edit'); ?>">Edit Profile</a>
                            </li>
                            <!-- Logout Link -->
                            <li>
                                <a class="dropdown-item" href="<?= base_url('auth/logout'); ?>">Logout</a>
                            </li>
                        </ul>
                    </div>
                </div>                    
                <?php else : ?>
                    <a href="#login" class="btn btn-outline-light me-2">Login</a>
                    <a href="<?= base_url('auth/register') ?>" class="btn btn-warning">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>


    <!-- Main Content -->
    <div class="content">
        <div class="container my-5 bg-white p-5 bg-opacity-75 rounded-5">
            <!-- This will be replaced by the content of individual pages -->
            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-secondary text-white text-center py-3">
        Eastern Visayas State University - Copyright © 2012-2025 All Rights Reserved
        <p><a class="text-white" href="<?= base_url('privacy.html') ?>">Privacy Policy</a> | <a class="text-white" href="<?= base_url('terms.html') ?>">Terms & Conditions</a></p>
    </footer>
</div>

<!-- Scripts -->
<script src="<?= base_url('node_modules/bootstrap/dist/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('adminlte/dist/js/adminlte.min.js') ?>"></script>

</body>
</html>
