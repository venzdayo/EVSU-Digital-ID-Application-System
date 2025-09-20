<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="content-wrapper p-5">
    <h1 class="mb-4">Pending Applications</h1>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php elseif (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <!-- Upload Receipt -->
    <h3 class="mt-4">Upload Receipt</h3>
    <table class="table table-bordered table-striped">
        <thead class="table-info">
            <tr>
                <th>Student ID</th>
                <th>Last Updated</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($uploadData as $row): ?>
                <tr>
                    <td><?= esc($row['student_id']) ?></td>
                    <td><?= esc(date('Y-m-d', strtotime($row['date_applied']))) ?></td>
                    <td>
                        <a href="<?= site_url('admin_application_page?id=' . $row['id']) ?>" class="btn btn-primary btn-sm">View</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- SASO Approval -->
    <h3 class="mt-5">SASO Approval</h3>
    <table class="table table-bordered table-striped">
        <thead class="table-warning">
            <tr>
                <th>Student ID</th>
                <th>Last Updated</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sasoData as $row): ?>
                <tr>
                    <td><?= esc($row['student_id']) ?></td>
                    <td><?= esc(date('Y-m-d', strtotime($row['date_applied']))) ?></td>
                    <td>
                        <a href="<?= site_url('admin_application_page?id=' . $row['id']) ?>" class="btn btn-primary btn-sm">View</a>
                        <button class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#receiptModal<?= $row['id'] ?>">View Receipt</button>
                        <a href="<?= site_url('admin/approve_application?id=' . $row['id']) ?>" class="btn btn-success btn-sm">Approve</a>
                    </td>
                </tr>

                <!-- Receipt Modal -->
                <div class="modal fade" id="receiptModal<?= $row['id'] ?>" tabindex="-1" aria-labelledby="receiptLabel<?= $row['id'] ?>" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="receiptLabel<?= $row['id'] ?>">Receipt for <?= esc($row['student_id']) ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center">
                                <img src="<?= base_url('uploads/receipts/' . $row['receipt']) ?>" class="img-fluid" alt="Receipt">
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Printing -->
    <h3 class="mt-5">Printing</h3>
    <table class="table table-bordered table-striped">
        <thead class="table-purple">
            <tr>
                <th>Student ID</th>
                <th>Last Updated</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($printingData as $row): ?>
                <tr>
                    <td><?= esc($row['student_id']) ?></td>
                    <td><?= esc(date('Y-m-d', strtotime($row['date_applied']))) ?></td>
                    <td>
                        <a href="<?= site_url('admin_application_page?id=' . $row['id']) ?>" class="btn btn-primary btn-sm">View</a>
                        <a href="<?= site_url('admin/confirm_print?id=' . $row['id']) ?>" class="btn btn-success btn-sm">Confirm Print</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Ready for Pickup -->
    <h3 class="mt-5">Ready for Pickup</h3>
    <table class="table table-bordered table-striped">
        <thead class="table-success">
            <tr>
                <th>Student ID</th>
                <th>Last Updated</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pickupData as $row): ?>
                <tr>
                    <td><?= esc($row['student_id']) ?></td>
                    <td><?= esc(date('Y-m-d', strtotime($row['date_applied']))) ?></td>
                    <td>
                        <a href="<?= site_url('admin_application_page?id=' . $row['id']) ?>" class="btn btn-primary btn-sm">View</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
