<!-- app/Views/dashboard.php -->
<?= $this->extend('layouts/base') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-8 mb-5">
        <h1 class="text-primary">Welcome to the ID Application & Renewal System</h1>
        <p class="lead">
            Streamline your ID application process online — no need to go through every office for every step! If you don't have an account yet, register with the button below.
        </p>
        <a href="<?= base_url('application/register') ?>" class="btn btn-warning">Get Started</a>
    </div>

    <hr>

    <div class="col-md-12">
        <h2 id="login" class="text-primary text-center">Manage Your Application</h2>

        <?php if (session()->get('user')): ?>
            <p class="text-center">You're already logged in.</p>
            <div class="text-center">
                <a href="<?= base_url('dashboard') ?>" class="btn btn-success">Go to Dashboard</a>
            </div>
        <?php else: ?>
            <p class="text-center">Log in to view, track, or update your pending applications.</p>

            <!-- Login Form -->
            <form action="<?= site_url('auth/dologin') ?>" method="POST">
                <div class="mb-3">
                    <label for="studentID" class="form-label">Student ID</label>
                    <input type="text" class="form-control" name="studentID" id="studentID" placeholder="Enter your student ID" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Enter your password" required>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Login</button>
                </div>
            </form>
            <div class="text-center mt-3">
                <a href="https://apps.evsu.edu.ph/students/reset_password">Forgot password?</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
