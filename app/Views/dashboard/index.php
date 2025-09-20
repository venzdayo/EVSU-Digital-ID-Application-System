<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>

<div class="content-wrapper p-5">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Welcome, <?= esc($user['first_name']) ?>!</h1>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            
            <!-- Basic Info -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="info-box">
                        <span class="info-box-icon bg-primary"><i class="fas fa-user"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Name</span>
                            <span class="info-box-number"><?= esc($user['first_name'] . ' ' . $user['last_name']) ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 d-flex align-items-center">
                    <a href="<?= site_url('apply_id') ?>" class="btn btn-primary me-2">Apply for ID</a>
                    <a href="<?= site_url('user/edit') ?>" class="btn btn-secondary">Edit Student Info</a>
                </div>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <!-- Pending Application -->
            <div class="row">
                <div class="col-md-8">
                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Pending Application</h3>
                        </div>
                        <div class="card-body">
                            <?php if ($pendingApplication): ?>
                                <div class="mb-3">
                                    <strong><?= esc($pendingApplication['reason']) ?></strong>
                                    <p><?= esc($pendingApplication['description']) ?></p>
                                    <a href="<?= site_url('application_page') ?>" class="btn btn-secondary">View Application</a>
                                    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelAppModal">Cancel Application</button>
                                </div>
                                <p class="text-muted">Applied on: <?= date("F j, Y, g:i A", strtotime($pendingApplication['date_applied'])) ?></p>

                                <!-- Modal -->
                                <div class="modal fade" id="cancelAppModal" tabindex="-1" aria-labelledby="cancelAppModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <form action="<?= site_url('cancel_application') ?>" method="post">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="cancelAppModalLabel">Cancel Application</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="application_id" value="<?= $pendingApplication['id'] ?>">
                                                    <div class="mb-3">
                                                        <label for="cancel_reason" class="form-label">Reason</label>
                                                        <textarea name="cancel_reason" id="cancel_reason" class="form-control" required></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-danger">Confirm Cancellation</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <p class="text-muted">No pending applications.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- History -->
            <div class="row">
                <div class="col-12">
                    <div class="card card-secondary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Application History</h3>
                        </div>
                        <div class="card-body">
                            <p class="text-danger fst-italic">Unless absolutely necessary, you should not delete any of the records.</p>
                            <?php if ($completedApplications): ?>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Date Applied</th>
                                                <th>Reason</th>
                                                <th>Status</th>
                                                <th>Description</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($completedApplications as $application): ?>
                                                <tr>
                                                    <td><?= date("F j, Y, g:i A", strtotime($application['date_applied'])) ?></td>
                                                    <td><?= esc($application['reason']) ?></td>
                                                    <td><?= esc($application['status']) ?></td>
                                                    <td><?= esc($application['description']) ?></td>
                                                    <td>
                                                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $application['id'] ?>">
                                                            Delete
                                                        </button>

                                                        <!-- Delete Modal -->
                                                        <div class="modal fade" id="deleteModal<?= $application['id'] ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?= $application['id'] ?>" aria-hidden="true">
                                                            <div class="modal-dialog modal-dialog-centered">
                                                                <div class="modal-content">
                                                                    <form action="<?= site_url('delete_application') ?>" method="post">
                                                                        <div class="modal-header bg-danger">
                                                                            <h5 class="modal-title text-light" id="deleteModalLabel<?= $application['id'] ?>">Warning!</h5>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <p>Are you sure you want to delete this record? This action cannot be undone.</p>
                                                                            <p><strong>Unless absolutely necessary, do not delete this application record.</strong></p>
                                                                            <input type="hidden" name="application_id" value="<?= $application['id'] ?>">
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                            <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <p class="text-muted">No completed applications.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>


        </div><!-- /.container-fluid -->
    </section>
</div>

<?= $this->endSection() ?>
