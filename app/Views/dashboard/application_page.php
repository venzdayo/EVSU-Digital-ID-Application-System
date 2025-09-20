<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="content-wrapper p-5">
    <h2>Application Progress</h2>

    <?php if (!$application): ?>
        <p class="text-muted">No active application found.</p>
    <?php else: ?>
        <h4 class="mb-4 text-gray"><?= esc($application['reason']) ?></h4>

        <?php
            $steps = ['Upload Receipt', 'SASO Approval', 'Printing', 'Ready for Pickup'];
            $currentStep = array_search($application['description'], $steps);
        ?>

        <!-- Bootstrap Stepper -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <?php foreach ($steps as $index => $step): ?>
                <div class="text-center flex-fill">
                    <?php
                        $badgeClass = 'bg-secondary';
                        $textClass = 'text-muted';

                        if ($index < $currentStep) {
                            $badgeClass = 'bg-success';
                            $textClass = 'text-success';
                        } elseif ($index == $currentStep) {
                            $badgeClass = 'bg-primary';
                            $textClass = 'text-primary fw-bold';
                        }
                    ?>
                    <span class="badge <?= $badgeClass ?> rounded-pill py-2 px-3"><?= $index + 1 ?></span>
                    <div class="small mt-2 <?= $textClass ?>"><?= $step ?></div>
                </div>
                <?php if ($index < count($steps) - 1): ?>
                    <div class="flex-fill border-top mx-2"></div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <!-- Step-Specific Content -->
        <?php if ($application['description'] === 'Upload Receipt'): ?>
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <strong>Step 1: Upload Your Payment Receipt</strong>
                </div>
                <div class="card-body">
                    <p class="mb-3">Please proceed to the EVSU Cashier to pay the replacement fee for your damaged ID. Once done, upload a clear image or PDF of your official receipt below.</p>

                    <form action="<?= base_url('submit_receipt') ?>" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="receipt" class="form-label">Upload Receipt</label>
                            <input type="file" class="form-control" id="receipt" name="receipt" accept=".jpg,.jpeg,.png,.pdf" required>
                        </div>

                        <button type="submit" class="btn btn-success">Submit Receipt</button>
                    </form>
                </div>
            </div>

        <?php elseif ($application['description'] === 'Ready for Pickup'): ?>
            <div class="alert alert-success">
                <strong>Your ID is ready for pickup!</strong> Once you have successfully picked it up from the printing press or SASO office, please confirm by completing the application below.
            </div>

            <form action="<?= base_url('complete_application') ?>" method="post">
                <input type="hidden" name="application_id" value="<?= esc($application['id']) ?>">
                <button type="submit" class="btn btn-primary">Complete Application</button>
            </form>

        <?php else: ?>
            <div class="alert alert-info">
                Current step: <strong><?= esc($application['description']) ?></strong>. Please wait while we process your application.
            </div>
            <?php if (!empty($application['receipt'])): ?>
                <div class="mt-3">
                    <p><strong>Uploaded Receipt:</strong></p>
                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#receiptModal">
                        View Receipt
                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="receiptModal" tabindex="-1" aria-labelledby="receiptModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="receiptModalLabel">Uploaded Receipt</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-center">
                                    <?php if (pathinfo($application['receipt'], PATHINFO_EXTENSION) === 'pdf'): ?>
                                        <iframe src="<?= base_url('uploads/receipts/' . $application['receipt']) ?>" width="100%" height="500px" style="border: none;"></iframe>
                                    <?php else: ?>
                                        <img src="<?= base_url('uploads/receipts/' . $application['receipt']) ?>" alt="Receipt Image" class="img-fluid">
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
