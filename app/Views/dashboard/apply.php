<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="content-wrapper p-5">
    <section class="content">
        <div class="container">
            <h3>Review Your Information</h3>
            <p>If anything is incorrect, please <a href="<?= base_url('profile/edit') ?>" class="text-primary">update your profile</a> before proceeding.</p>

            <!-- User Info Table -->
            <table class="table table-bordered">
                <tr><th>Student ID</th><td><?= esc($user['student_id']) ?></td></tr>
                <tr><th>First Name</th><td><?= esc($user['first_name']) ?></td></tr>
                <tr><th>Middle Initial</th><td><?= esc($user['middle_initial'] ?? 'N/A') ?></td></tr>
                <tr><th>Last Name</th><td><?= esc($user['last_name']) ?></td></tr>
                <tr><th>Program</th><td><?= esc($user['program']) ?></td></tr>
                <tr><th>Address</th><td><?= esc($user['address']) ?></td></tr>
                <tr><th>Emergency Contact</th><td><?= esc($user['emergency_contact']) ?></td></tr>
                <tr><th>Emergency Number</th><td><?= esc($user['emergency_number']) ?></td></tr>
                <tr><th>Profile Picture</th>
                    <td><a href="<?= esc($user['picture']) ?>" data-bs-toggle="modal" data-bs-target="#profilePictureModal">View</a></td></tr>
                <tr><th>Signature</th>
                    <td><a href="<?= esc($user['signature']) ?>" data-bs-toggle="modal" data-bs-target="#signatureModal">View</a></td></tr>
            </table>

            <!-- Reason for ID Request -->
            <form action="<?= base_url('application/submit') ?>" method="post">
                <div class="mb-3">
                    <label for="reason" class="form-label">Reason for ID Request</label>
                    <select class="form-control" id="reason" name="reason" required>
                        <option value="" disabled selected>Select a reason</option>
                        <option value="First-time ID">First-time getting an ID</option>
                        <option value="Lost ID">Lost ID</option>
                        <option value="Damaged ID">Damaged ID</option>
                    </select>
                </div>

                <!-- Confirmation Modal Trigger -->
                <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#confirmApplyModal">
                    Apply for ID
                </button>

                <!-- Modal -->
                <div class="modal fade" id="confirmApplyModal" tabindex="-1" aria-labelledby="confirmApplyModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Confirm ID Application</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                Please ensure all information is correct before proceeding.
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Yes, Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>

<!-- Modals -->
<div class="modal fade" id="profilePictureModal" tabindex="-1" aria-labelledby="profilePictureModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center">
            <div class="modal-body">
                <img src="<?= esc($user['picture']) ?>" alt="Profile Picture" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="signatureModal" tabindex="-1" aria-labelledby="signatureModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center">
            <div class="modal-body">
                <img src="<?= esc($user['signature']) ?>" alt="Signature" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
