<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="content-wrapper p-5">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php elseif (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <h1><?= esc($application['student_id']) ?></h1>
    <h4 class="text-muted"><?= esc($application['reason']) ?></h4>

    <div class="mb-3">
        <span class="badge rounded-pill bg-<?= $application['status'] === 'Completed' ? 'success' : ($application['status'] === 'Cancelled' ? 'danger' : 'warning') ?>">
            <?= esc($application['status']) ?>
        </span>
    </div>

    <p><strong>Date Applied:</strong> <?= esc(date('F d, Y', strtotime($application['date_applied']))) ?></p>
    <p><strong>Description:</strong> <?= esc($application['description']) ?></p>

    <!-- Receipt Modal if Exists -->
    <?php if (!empty($application['receipt'])): ?>
        <button class="btn btn-secondary mb-3" data-bs-toggle="modal" data-bs-target="#receiptModal">View Receipt</button>

        <div class="modal fade" id="receiptModal" tabindex="-1" aria-labelledby="receiptLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="receiptLabel">Receipt</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img src="<?= base_url('uploads/receipts/' . $application['receipt']) ?>" class="img-fluid" alt="Receipt">
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Action Buttons -->
    <?php if ($application['status'] === 'Pending'): ?>
        <div class="mt-3">

            <!-- Cancel Application Button Trigger -->
            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelAppModal">
                Cancel Application
            </button>

            <!-- Cancel Confirmation Modal -->
            <div class="modal fade" id="cancelAppModal" tabindex="-1" aria-labelledby="cancelAppModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form action="<?= site_url('admin/cancel_application') ?>" method="post">
                            <div class="modal-header">
                                <h5 class="modal-title" id="cancelAppModalLabel">Cancel Application</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="application_id" value="<?= esc($application['id']) ?>">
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

            <?php if ($application['description'] === 'SASO Approval'): ?>
                <a href="<?= site_url('admin/approve_application?id=' . $application['id']) ?>" class="btn btn-success">Approve</a>
            <?php elseif ($application['description'] === 'Printing'): ?>
                <a href="<?= site_url('admin/confirm_print?id=' . $application['id']) ?>" class="btn btn-success">Confirm Print</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
