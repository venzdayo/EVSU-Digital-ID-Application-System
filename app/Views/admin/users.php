<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="content-wrapper p-5">
    <h1 class="mb-4">User Management</h1>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Registered Users</h3>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Student ID</th>
                        <th>Full Name</th>
                        <th>Program</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= esc($user['student_id']) ?></td>
                            <td><?= esc($user['first_name'] . ' ' . $user['middle_initial'] . '. ' . $user['last_name']) ?></td>
                            <td><?= esc($user['program']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
