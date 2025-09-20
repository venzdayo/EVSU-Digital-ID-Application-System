<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="content-wrapper p-5">
    <h2>Edit Profile</h2>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php elseif (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <!-- First Name -->
    <form action="<?= site_url('user/update') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="updateField" value="first_name">
        <div class="mb-3">
            <label for="firstName">First Name</label>
            <div class="d-flex align-items-center">
                <input type="text" class="form-control" name="firstName" value="<?= esc($user['first_name']) ?>" required>
                <button type="submit" class="btn btn-sm btn-primary ms-2">Update</button>
            </div>
        </div>
    </form>

    <!-- Middle Initial -->
    <form action="<?= site_url('user/update') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="updateField" value="middle_initial">
        <div class="mb-3">
            <label for="middleInitial">Middle Initial</label>
            <div class="d-flex align-items-center">
                <input type="text" class="form-control" name="middleInitial" value="<?= esc($user['middle_initial']) ?>" maxlength="1">
                <button type="submit" class="btn btn-sm btn-primary ms-2">Update</button>
            </div>
        </div>
    </form>

    <!-- Last Name -->
    <form action="<?= site_url('user/update') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="updateField" value="last_name">
        <div class="mb-3">
            <label for="lastName">Last Name</label>
            <div class="d-flex align-items-center">
                <input type="text" class="form-control" name="lastName" value="<?= esc($user['last_name']) ?>" required>
                <button type="submit" class="btn btn-sm btn-primary ms-2">Update</button>
            </div>
        </div>
    </form>

    <!-- Program -->
    <form action="<?= site_url('user/update') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="updateField" value="program">
        <div class="mb-3">
            <label for="program">Program</label>
            <div class="d-flex align-items-center">
                <select class="form-control" id="program" name="program" required>
                    <option value="" disabled <?= empty($user['program']) ? 'selected' : '' ?>>Select Your Program</option>

                    <!-- College of Architecture and Allied Discipline -->
                    <option value="BSAr" <?= $user['program'] == 'BSAr' ? 'selected' : '' ?>>Bachelor of Science in Architecture (BSAr)</option>
                    <option value="BSID" <?= $user['program'] == 'BSID' ? 'selected' : '' ?>>Bachelor of Science in Interior Design (BSID)</option>

                    <!-- College of Arts and Sciences -->
                    <option value="BSEcon" <?= $user['program'] == 'BSEcon' ? 'selected' : '' ?>>Bachelor of Science in Economics (BSEcon)</option>
                    <option value="BSFil" <?= $user['program'] == 'BSFil' ? 'selected' : '' ?>>Batsilyer ng Sining sa Filipino (BSFil)</option>
                    <option value="BAEL" <?= $user['program'] == 'BAEL' ? 'selected' : '' ?>>Bachelor of Arts in English Language (BAEL)</option>
                    <option value="BSMath" <?= $user['program'] == 'BSMath' ? 'selected' : '' ?>>Bachelor of Science in Mathematics (BSMath)</option>
                    <option value="BSES" <?= $user['program'] == 'BSES' ? 'selected' : '' ?>>Bachelor of Science in Environmental Science (BSES)</option>
                    <option value="BSChem" <?= $user['program'] == 'BSChem' ? 'selected' : '' ?>>Bachelor of Science in Chemistry (BSChem)</option>
                    <option value="BSStat" <?= $user['program'] == 'BSStat' ? 'selected' : '' ?>>Bachelor of Science in Statistics (BSStat)</option>

                    <!-- College of Business and Entrepreneurship -->
                    <option value="BSE" <?= $user['program'] == 'BSE' ? 'selected' : '' ?>>Bachelor of Science in Entrepreneurship (BSE)</option>
                    <option value="BSOA" <?= $user['program'] == 'BSOA' ? 'selected' : '' ?>>Bachelor of Science in Office Administration (BSOA)</option>
                    <option value="BSA" <?= $user['program'] == 'BSA' ? 'selected' : '' ?>>Bachelor of Science in Accountancy (BSA)</option>
                    <option value="BSM" <?= $user['program'] == 'BSM' ? 'selected' : '' ?>>Bachelor of Science in Marketing (BSM)</option>

                    <!-- College of Education -->
                    <option value="BSEd-Math" <?= $user['program'] == 'BSEd-Math' ? 'selected' : '' ?>>Bachelor of Secondary Education (BSEd) - Mathematics</option>
                    <option value="BSEd-Sci" <?= $user['program'] == 'BSEd-Sci' ? 'selected' : '' ?>>Bachelor of Secondary Education (BSEd) - Science</option>
                    <option value="BCAEd" <?= $user['program'] == 'BCAEd' ? 'selected' : '' ?>>Bachelor of Culture & Arts Education (BCAEd)</option>
                    <option value="BPEd" <?= $user['program'] == 'BPEd' ? 'selected' : '' ?>>Bachelor of Physical Education (BPEd)</option>
                    <option value="BEED" <?= $user['program'] == 'BEED' ? 'selected' : '' ?>>Bachelor in Elementary Education (BEED)</option>
                    <option value="BTVTEd-FSM" <?= $user['program'] == 'BTVTEd-FSM' ? 'selected' : '' ?>>Bachelor of Technical-Vocational Teacher Education (BTVTEd) - Food and Service Management</option>
                    <option value="BTVTEd-CC" <?= $user['program'] == 'BTVTEd-CC' ? 'selected' : '' ?>>Bachelor of Technical-Vocational Teacher Education (BTVTEd) - Civil and Construction</option>
                    <option value="BTVTEd-AT" <?= $user['program'] == 'BTVTEd-AT' ? 'selected' : '' ?>>Bachelor of Technical-Vocational Teacher Education (BTVTEd) - Automotive Technology</option>
                    <option value="BTVTEd-ET" <?= $user['program'] == 'BTVTEd-ET' ? 'selected' : '' ?>>Bachelor of Technical-Vocational Teacher Education (BTVTEd) - Electrical Technology</option>
                    <option value="BTVTEd-GFD" <?= $user['program'] == 'BTVTEd-GFD' ? 'selected' : '' ?>>Bachelor of Technical-Vocational Teacher Education (BTVTEd) - Garments, Fashion & Design</option>
                    <option value="BTVTEd-HVACR" <?= $user['program'] == 'BTVTEd-HVACR' ? 'selected' : '' ?>>Bachelor of Technical-Vocational Teacher Education (BTVTEd) - Heating, Ventilating, Air-Conditioning and Refrigeration Technology</option>
                    <option value="BTLEd-IA" <?= $user['program'] == 'BTLEd-IA' ? 'selected' : '' ?>>Bachelor of Technology & Livelihood Education (BTLEd) - Industrial Arts</option>
                    <option value="BTLEd-HE" <?= $user['program'] == 'BTLEd-HE' ? 'selected' : '' ?>>Bachelor of Technology & Livelihood Education (BTLEd) - Home Economics</option>
                    <option value="DTS" <?= $user['program'] == 'DTS' ? 'selected' : '' ?>>Diploma in Teaching Secondary (DTS)</option>

                    <!-- College of Engineering -->
                    <option value="BSChE" <?= $user['program'] == 'BSChE' ? 'selected' : '' ?>>Bachelor of Science in Chemical Engineering (BSChE)</option>
                    <option value="BSCE" <?= $user['program'] == 'BSCE' ? 'selected' : '' ?>>Bachelor of Science in Civil Engineering (BSCE)</option>
                    <option value="BSEE" <?= $user['program'] == 'BSEE' ? 'selected' : '' ?>>Bachelor of Science in Electrical Engineering (BSEE)</option>
                    <option value="BSECE" <?= $user['program'] == 'BSECE' ? 'selected' : '' ?>>Bachelor of Science in Electronics Engineering (BSECE)</option>
                    <option value="BSGE" <?= $user['program'] == 'BSGE' ? 'selected' : '' ?>>Bachelor of Science in Geodetic Engineering (BSGE)</option>
                    <option value="BSME" <?= $user['program'] == 'BSME' ? 'selected' : '' ?>>Bachelor of Science in Mechanical Engineering (BSME)</option>
                    <option value="BSIE" <?= $user['program'] == 'BSIE' ? 'selected' : '' ?>>Bachelor of Science in Industrial Engineering (BSIE)</option>
                    <option value="BSIT" <?= $user['program'] == 'BSIT' ? 'selected' : '' ?>>Bachelor of Science in Information Technology (BSIT)</option>

                    <!-- College of Technology -->
                    <option value="BSHM" <?= $user['program'] == 'BSHM' ? 'selected' : '' ?>>Bachelor of Science in Hospitality Management (BSHM)</option>
                    <option value="BSND" <?= $user['program'] == 'BSND' ? 'selected' : '' ?>>Bachelor of Science in Nutrition & Dietetics (BSND)</option>
                    <option value="BIndTech" <?= $user['program'] == 'BIndTech' ? 'selected' : '' ?>>Bachelor of Industrial Technology (BIndTech)</option>
                    <option value="BSMT-Auto" <?= $user['program'] == 'BSMT-Auto' ? 'selected' : '' ?>>Bachelor of Science in Mechanical Technology - Automotive</option>
                    <option value="BSMT-Met" <?= $user['program'] == 'BSMT-Met' ? 'selected' : '' ?>>Bachelor of Science in Mechanical Technology - Metallurgy</option>
                    <option value="BSMT-Machine" <?= $user['program'] == 'BSMT-Machine' ? 'selected' : '' ?>>Bachelor of Science in Mechanical Technology - Machine Shop</option>
                    <option value="BSMT-Welding" <?= $user['program'] == 'BSMT-Welding' ? 'selected' : '' ?>>Bachelor of Science in Mechanical Technology - Welding and Fabrication</option>
                </select>
                <button type="submit" class="btn btn-sm btn-primary ms-2">Update</button>
            </div>
        </div>
    </form>

    <!-- Address -->
    <form action="<?= site_url('user/update') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="updateField" value="address">
        <div class="mb-3">
            <label for="address">Address</label>
            <div class="d-flex align-items-center">
                <input type="text" class="form-control" name="address" value="<?= esc($user['address']) ?>" required>
                <button type="submit" class="btn btn-sm btn-primary ms-2">Update</button>
            </div>
        </div>
    </form>

    <!-- Emergency Contact -->
    <form action="<?= site_url('user/update') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="updateField" value="emergency_contact">
        <div class="mb-3">
            <label for="emergencyContact">Emergency Contact</label>
            <div class="d-flex align-items-center">
                <input type="text" class="form-control" name="emergencyContact" value="<?= esc($user['emergency_contact']) ?>" required>
                <button type="submit" class="btn btn-sm btn-primary ms-2">Update</button>
            </div>
        </div>
    </form>

    <!-- Emergency Number -->
    <form action="<?= site_url('user/update') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="updateField" value="emergency_number">
        <div class="mb-3">
            <label for="emergencyNumber">Emergency Number</label>
            <div class="d-flex align-items-center">
                <input type="text" class="form-control" name="emergencyNumber" value="<?= esc($user['emergency_number']) ?>" required>
                <button type="submit" class="btn btn-sm btn-primary ms-2">Update</button>
            </div>
        </div>
    </form>

    <!-- Profile Picture -->
    <form action="<?= site_url('user/update') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="updateField" value="picture">
        <div class="mb-3">
            <label for="picture">Profile Picture</label>
            <div class="d-flex align-items-center">
                <input type="file" class="form-control" name="picture" required>
                <button type="submit" class="btn btn-sm btn-primary ms-2">Update</button>
            </div>
            <?php if (!empty($user['picture'])): ?>
                <div class="mt-2">
                    <small>Current: <a href="#" data-bs-toggle="modal" data-bs-target="#profilePictureModal">View Picture</a></small>
                </div>
            <?php else: ?>
                <small>No file uploaded</small>
            <?php endif; ?>
    </div>
    </form>

            <!-- Profile Picture Modal -->
            <div class="modal fade" id="profilePictureModal" tabindex="-1" aria-labelledby="profilePictureModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="profilePictureModalLabel">Profile Picture</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center">
                            <img src="<?= base_url($user['picture']) ?>" alt="Profile Picture" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>

    <!-- Signature -->
    <form action="<?= site_url('user/update') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="updateField" value="signature">
        <div class="mb-3">
            <label for="signature">Signature</label>
            <div class="d-flex align-items-center">
                <input type="file" class="form-control" name="signature" required>
                <button type="submit" class="btn btn-sm btn-primary ms-2">Update</button>
            </div>
            <?php if (!empty($user['signature'])): ?>
                <div class="mt-2">
                    <small>Current: <a href="#" data-bs-toggle="modal" data-bs-target="#signatureModal">View Signature</a></small>
                </div>
            <?php else: ?>
                <small>No file uploaded</small>
            <?php endif; ?>
        </div>
    </form>

                <!-- Signature Modal -->
                <div class="modal fade" id="signatureModal" tabindex="-1" aria-labelledby="signatureModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="signatureModalLabel">Signature Preview</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center">
                                <img src="<?= base_url($user['signature']) ?>" alt="Signature" class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>

</div>

<?= $this->endSection() ?>
