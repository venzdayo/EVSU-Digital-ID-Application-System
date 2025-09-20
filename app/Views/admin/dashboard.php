<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="content-wrapper p-5">
    <h1 class="mb-4">Admin Dashboard</h1>

    <!-- Full-width Pending Applications Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>Pending Applications</h3>
                    <p>View and monitor applications still in progress</p>
                </div>
                <div class="icon">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <a href="<?= site_url('admin_pending') ?>" class="small-box-footer">View Pending <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <!-- Card Buttons -->
    <div class="row mb-4">
        <div class="col-lg-6 col-md-6 col-sm-12">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>Resolved Applications</h3>
                    <p>Manage student ID applications</p>
                </div>
                <div class="icon">
                    <i class="fas fa-id-card"></i>
                </div>
                <a href="<?= site_url('admin_applications') ?>" class="small-box-footer">View Applications <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-6 col-md-6 col-sm-12">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>Users</h3>
                    <p>Manage registered users</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <a href="<?= site_url('admin_users') ?>" class="small-box-footer">View Users <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <!-- Application Statistics Section -->
    <div class="row mb-4">

        <!-- Pie Chart for Pending Breakdown -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">
                    <h3 class="card-title">Pending Applications Breakdown</h3>
                </div>
                <div class="card-body">
                    <canvas id="pendingPieChart" width="100" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- Completed vs Cancelled Stats -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">
                    <h3 class="card-title">Completed vs Cancelled</h3>
                </div>
                <div class="card-body d-flex flex-column justify-content-center align-items-center">
                    <h4>✅ Completed: <strong><?= $stats['completed'] ?></strong></h4>
                    <h4>❌ Cancelled: <strong><?= $stats['cancelled'] ?></strong></h4>
                </div>
            </div>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('pendingPieChart').getContext('2d');

            const dataValues = [
                <?= $stats['pending_upload'] ?>,
                <?= $stats['pending_saso'] ?>,
                <?= $stats['pending_printing'] ?>,
                <?= $stats['pending_pickup'] ?>
            ];

            const hasData = dataValues.some(val => val > 0);

            const chartData = hasData
                ? {
                    labels: ['Upload Receipt', 'SASO Approval', 'Printing', 'Ready for Pickup'],
                    datasets: [{
                        data: dataValues,
                        backgroundColor: ['#17a2b8', '#ffc107', '#6f42c1', '#20c997']
                    }]
                }
                : {
                    labels: ['No Pending Applications'],
                    datasets: [{
                        data: [1],
                        backgroundColor: ['#d6d6d6']
                    }]
                };

            new Chart(ctx, {
                type: 'pie',
                data: chartData,
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 20
                            }
                        }
                    }
                }
            });
        });
        </script>



    </div>

    <!-- Recent Application Updates Table -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Recent Application Updates</h3>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Student ID</th>
                        <th>Latest Update</th>
                        <th>Progress</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($recentApplications as $app): ?>
                    <tr>
                        <td><?= esc($app['student_id']) ?></td>
                        <td><?= esc(date('Y-m-d', strtotime($app['date_applied']))) ?></td>
                        <td><?= esc($app['description']) ?></td>
                        <td><a href="<?= site_url('admin_application_page?id=' . $app['id']) ?>" class="btn btn-primary btn-sm">View</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
