<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EVSU ID Application System</title>
    <link rel="icon" type="image/x-icon" href="<?= base_url('assets/logo.png') ?>">

    <!-- Bootstrap first -->
    <link rel="stylesheet" href="<?= base_url('node_modules/bootstrap/dist/css/bootstrap.min.css') ?>">

    <!-- Then AdminLTE -->
    <link rel="stylesheet" href="<?= base_url('adminlte/dist/css/adminlte.min.css') ?>">

    <!-- Finally, your custom styles -->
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
<body>

<div class="wrapper">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-primary py-3">
        <div class="container-fluid">
            <a class="navbar-brand text-white h1" href="<?= base_url() ?>">
                <img src="<?= base_url('assets/logo.png') ?>" alt="EVSU Logo" height="40" class="me-2">
                EVSU ID Application System
            </a>
            
            <!-- Navbar buttons -->
            <div class="d-flex">
                <a href="<?= base_url('auth/login') ?>" class="btn btn-outline-light me-2">Login</a>
                <a href="<?= base_url('auth/register') ?>" class="btn btn-warning">Register</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="content">
        <div class="container my-5 bg-white p-5 opacity-75 rounded-5">
            <h2 class="text-primary mb-4">Registration Form</h2>
            
            <!-- Register Form -->
            <form id="registerForm" action="<?= site_url('register') ?>" method="post" enctype="multipart/form-data" novalidate>
                <!-- CSRF Token -->
                <?= csrf_field() ?>

                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger">
                        <ul>
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="row g-3">
                    <!-- Picture Upload -->
                    <div class="col-md-12">
                        <label for="picture" class="form-label">Upload Your Picture</label>
                        <input type="file" class="form-control <?= ($validation->hasError('picture')) ? 'is-invalid' : '' ?>" id="picture" name="picture" accept="image/*" required>
                        <?php if ($validation->hasError('picture')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('picture') ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Name Fields -->
                    <div class="col-md-5">
                        <label for="firstName" class="form-label">First Name</label>
                        <input type="text" class="form-control <?= ($validation->hasError('firstName')) ? 'is-invalid' : '' ?>" id="firstName" name="firstName" value="<?= old('firstName') ?>" required>
                        <?php if ($validation->hasError('firstName')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('firstName') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-2">
                        <label for="middleInitial" class="form-label">Middle Initial (Optional)</label>
                        <input type="text" class="form-control <?= ($validation->hasError('middleInitial')) ? 'is-invalid' : '' ?>" id="middleInitial" name="middleInitial" value="<?= old('middleInitial') ?>" maxlength="1">
                        <?php if ($validation->hasError('middleInitial')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('middleInitial') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-5">
                        <label for="lastName" class="form-label">Last Name</label>
                        <input type="text" class="form-control <?= ($validation->hasError('lastName')) ? 'is-invalid' : '' ?>" id="lastName" name="lastName" value="<?= old('lastName') ?>" required>
                        <?php if ($validation->hasError('lastName')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('lastName') ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Password -->
                    <div class="col-md-6">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control <?= ($validation->hasError('password')) ? 'is-invalid' : '' ?>" id="password" name="password" value="<?= old('password') ?>" oninput="validatePasswords()" required>
                        <?php if ($validation->hasError('password')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('password') ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Repeat Password -->
                    <div class="col-md-6">
                        <label for="confirmPassword" class="form-label">Repeat Password</label>
                        <input type="password" class="form-control <?= ($validation->hasError('confirmPassword')) ? 'is-invalid' : '' ?>" id="confirmPassword" name="confirmPassword" value="<?= old('confirmPassword') ?>" oninput="validatePasswords()" required>
                        <small id="passwordMismatch" class="text-danger"></small>
                        <?php if ($validation->hasError('confirmPassword')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('confirmPassword') ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Student ID -->
                    <div class="col-md-6">
                        <label for="studentID" class="form-label">Student ID</label>
                        <input type="text" class="form-control <?= ($validation->hasError('studentID')) ? 'is-invalid' : '' ?>" id="studentID" name="studentID" value="<?= old('studentID') ?>" required>
                        <?php if ($validation->hasError('studentID')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('studentID') ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Program (Dropdown) -->
                    <div class="col-md-6">
                        <label for="program" class="form-label">Program</label>
                        <select class="form-control <?= ($validation->hasError('program')) ? 'is-invalid' : '' ?>" id="program" name="program" required>
                            <option value="" disabled selected>Select Your Program</option>
                            
                            <!-- College of Architecture and Allied Discipline -->
                            <option value="BSAr">Bachelor of Science in Architecture (BSAr)</option>
                            <option value="BSID">Bachelor of Science in Interior Design (BSID)</option>

                            <!-- College of Arts and Sciences -->
                            <option value="BSEcon">Bachelor of Science in Economics (BSEcon)</option>
                            <option value="BSFil">Batsilyer ng Sining sa Filipino (BSFil)</option>
                            <option value="BAEL">Bachelor of Arts in English Language (BAEL)</option>
                            <option value="BSMath">Bachelor of Science in Mathematics (BSMath)</option>
                            <option value="BSES">Bachelor of Science in Environmental Science (BSES)</option>
                            <option value="BSChem">Bachelor of Science in Chemistry (BSChem)</option>
                            <option value="BSStat">Bachelor of Science in Statistics (BSStat)</option>

                            <!-- College of Business and Entrepreneurship -->
                            <option value="BSE">Bachelor of Science in Entrepreneurship (BSE)</option>
                            <option value="BSOA">Bachelor of Science in Office Administration (BSOA)</option>
                            <option value="BSA">Bachelor of Science in Accountancy (BSA)</option>
                            <option value="BSM">Bachelor of Science in Marketing (BSM)</option>

                            <!-- College of Education -->
                            <option value="BSEd-Math">Bachelor of Secondary Education (BSEd) - Mathematics</option>
                            <option value="BSEd-Sci">Bachelor of Secondary Education (BSEd) - Science</option>
                            <option value="BCAEd">Bachelor of Culture & Arts Education (BCAEd)</option>
                            <option value="BPEd">Bachelor of Physical Education (BPEd)</option>
                            <option value="BEED">Bachelor in Elementary Education (BEED)</option>
                            <option value="BTVTEd-FSM">Bachelor of Technical-Vocational Teacher Education (BTVTEd) - Food and Service Management</option>
                            <option value="BTVTEd-CC">Bachelor of Technical-Vocational Teacher Education (BTVTEd) - Civil and Construction</option>
                            <option value="BTVTEd-AT">Bachelor of Technical-Vocational Teacher Education (BTVTEd) - Automotive Technology</option>
                            <option value="BTVTEd-ET">Bachelor of Technical-Vocational Teacher Education (BTVTEd) - Electrical Technology</option>
                            <option value="BTVTEd-GFD">Bachelor of Technical-Vocational Teacher Education (BTVTEd) - Garments, Fashion & Design</option>
                            <option value="BTVTEd-HVACR">Bachelor of Technical-Vocational Teacher Education (BTVTEd) - Heating, Ventilating, Air-Conditioning and Refrigeration Technology</option>
                            <option value="BTLEd-IA">Bachelor of Technology & Livelihood Education (BTLEd) - Industrial Arts</option>
                            <option value="BTLEd-HE">Bachelor of Technology & Livelihood Education (BTLEd) - Home Economics</option>
                            <option value="DTS">Diploma in Teaching Secondary (DTS)</option>

                            <!-- College of Engineering -->
                            <option value="BSChE">Bachelor of Science in Chemical Engineering (BSChE)</option>
                            <option value="BSCE">Bachelor of Science in Civil Engineering (BSCE)</option>
                            <option value="BSEE">Bachelor of Science in Electrical Engineering (BSEE)</option>
                            <option value="BSECE">Bachelor of Science in Electronics Engineering (BSECE)</option>
                            <option value="BSGE">Bachelor of Science in Geodetic Engineering (BSGE)</option>
                            <option value="BSME">Bachelor of Science in Mechanical Engineering (BSME)</option>
                            <option value="BSIE">Bachelor of Science in Industrial Engineering (BSIE)</option>
                            <option value="BSIT">Bachelor of Science in Information Technology (BSIT)</option>

                            <!-- College of Technology -->
                            <option value="BSHM">Bachelor of Science in Hospitality Management (BSHM)</option>
                            <option value="BSND">Bachelor of Science in Nutrition & Dietetics (BSND)</option>
                            <option value="BIndTech">Bachelor of Industrial Technology (BIndTech)</option>
                            <option value="BSMT-Auto">Bachelor of Science in Mechanical Technology - Automotive</option>
                            <option value="BSMT-Met">Bachelor of Science in Mechanical Technology - Metallurgy</option>
                            <option value="BSMT-Machine">Bachelor of Science in Mechanical Technology - Machine Shop</option>
                            <option value="BSMT-Welding">Bachelor of Science in Mechanical Technology - Welding and Fabrication</option>
                        </select>
                        <?php if ($validation->hasError('program')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('program') ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Address -->
                    <div class="col-md-12">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control <?= ($validation->hasError('address')) ? 'is-invalid' : '' ?>" id="address" name="address" rows="2" required><?= old('address') ?></textarea>
                        <?php if ($validation->hasError('address')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('address') ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Emergency Contact -->
                    <div class="col-md-6">
                        <label for="emergencyContact" class="form-label">Emergency Contact Person</label>
                        <input type="text" class="form-control <?= ($validation->hasError('emergencyContact')) ? 'is-invalid' : '' ?>" id="emergencyContact" name="emergencyContact" value="<?= old('emergencyContact') ?>" required>
                        <?php if ($validation->hasError('emergencyContact')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('emergencyContact') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label for="emergencyNumber" class="form-label">Emergency Contact Number</label>
                        <input type="tel" class="form-control <?= ($validation->hasError('emergencyNumber')) ? 'is-invalid' : '' ?>" id="emergencyNumber" name="emergencyNumber" pattern="[0-9]{11}" placeholder="09XXXXXXXXX" value="<?= old('emergencyNumber') ?>" required>
                        <?php if ($validation->hasError('emergencyNumber')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('emergencyNumber') ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Signature Upload -->
                    <div class="col-md-12">
                        <label for="signature" class="form-label">Upload Your Signature</label>
                        <input type="file" class="form-control <?= ($validation->hasError('signature')) ? 'is-invalid' : '' ?>" id="signature" name="signature" accept="image/*" required>
                        <?php if ($validation->hasError('signature')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('signature') ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Submit Button -->
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary w-100 mt-5">Submit Application</button>
                    </div>

                    <span class="mb-4 h6">Already registered? <a href="<?= base_url('auth/login') ?>" class="text-primary">Log-In</a></span>
                </div>
            </form>

            <script>
                function validatePasswords() {
                    const password = document.getElementById("password").value;
                    const confirmPassword = document.getElementById("confirmPassword").value;
                    const message = document.getElementById("passwordMismatch");

                    if (password !== confirmPassword) {
                        message.textContent = "Passwords do not match!";
                    } else {
                        message.textContent = "";
                    }
                }
            </script>

        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-secondary text-white text-center py-3">
        Eastern Visayas State University - Copyright © 2012-2025 All Rights Reserved
    </footer>
</div>

<!-- Scripts -->
<script src="<?= base_url('node_modules/bootstrap/dist/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('adminlte/dist/js/adminlte.min.js') ?>"></script>

</body>
</html>
