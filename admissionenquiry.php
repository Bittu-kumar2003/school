<?php
ob_start();
include('header.php');
include('connection.php');
if (isset($_POST['btn'])) {
    $student_name = trim($_POST['student_name']);
    $dob = trim($_POST['dob']);
    $class = $_POST['class'];
    $father_name = trim($_POST['father_name']);
    $father_occupation = trim($_POST['father_occupation']);
    $gender = $_POST['gender'];
    $blood_group = $_POST['blood_group'];
    $mother_name = trim($_POST['mother_name']);
    $guardian_phone = trim($_POST['guardian_phone']);
    $alternate_mobile = trim($_POST['alternate_mobile']);

    $address = trim($_POST['address']);

    //duplicate check
    $name = trim($_POST['student_name']);
    $dob = $_POST['dob'];
    $father = trim($_POST['father_name']);

    // Check if student already submitted
    $check = $conn->prepare("SELECT id FROM admissionenquiry WHERE student_name = ? AND dob = ? AND father_name = ?");
    $check->bind_param("sss", $name, $dob, $father);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        // Duplicate found
        echo "<script>alert('You have already submitted the form.'); window.location.href='admissionenquiry.php';</script>";

        exit();
    }
    $check->close();

    //data insert
    $stmt = $conn->prepare("INSERT INTO `admissionenquiry`(`student_name`, `dob`, `class`, `father_name`, `father_occupation`, `gender`, `blood_group`, `mother_name`, `guardian_phone`, `alternate_mobile`, `address`) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("ssssssssiis", $student_name, $dob, $class, $father_name, $father_occupation, $gender, $blood_group, $mother_name, $guardian_phone, $alternate_mobile, $address);
    $stmt->execute();
    if ($stmt) {
        echo "<script>alert('Message sent successfully.'); window.location.href='admissionenquiry.php';</script>";
        exit();
    } else {
        echo "<script>alert('Message not sent.'); window.location.href='admissionenquiry.php';</script>";
        exit();
    }
    $stmt->close();
    $conn->close();
}
?>
<!-- Navbar -->
<?php include('menu2.php') ?>
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header text-white text-center" style="background-color: #9d0808;">

            <h4 class="mb-0">Student Admission Form</h4>
        </div>
        <div class="card-body">
            <form action="#" method="post">
                <div class="row">
                    <!-- Left Column -->
                    <div class="col-md-6">
                        <!-- Student Name -->
                        <div class="mb-3">
                            <label for="student_name" class="form-label fw-bold">Student Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" id="student_name" name="student_name" placeholder="Enter full name" required>
                        </div>

                        <!-- Date of Birth -->
                        <?php
                        // restriction age

                        $max_dob = date('Y-m-d', strtotime('-3 years'));
                        ?>
                        <div class="mb-3">
                            <label for="dob" class="form-label fw-bold">Date of Birth <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="date" class="form-control form-control-lg" max="2022-12-31" id="dob" name="dob" required>

                            </div>
                            <small class="text-muted">Format: DD/MM/YYYY</small>
                        </div>

                        <!-- Class Selection -->
                        <div class="mb-3">
                            <label for="class" class="form-label fw-bold">Select Class <span class="text-danger">*</span></label>
                            <select class="form-select form-select-lg" id="class" name="class" required>
                                <option value="" disabled selected>Select Class</option>
                                <option value="Nursery">Nursery</option>
                                <option value="LKG">LKG</option>
                                <option value="UKG">UKG</option>
                                <option value="Class 1">Class 1</option>
                                <option value="Class 2">Class 2</option>
                                <option value="Class 3">Class 3</option>
                                <option value="Class 4">Class 4</option>
                                <option value="Class 5">Class 5</option>
                                <option value="Class 6">Class 6</option>
                                <option value="Class 7">Class 7</option>
                                <option value="Class 8">Class 8</option>

                            </select>
                        </div>

                        <!-- Father's Information -->
                        <div class="mb-3">
                            <label for="father_name" class="form-label fw-bold">Father's Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" id="father_name" name="father_name" placeholder="Father's full name" required>
                        </div>

                        <div class="mb-3">
                            <label for="father_occupation" class="form-label fw-bold">Father's Occupation <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" id="father_occupation" name="father_occupation" placeholder="Occupation" required>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-md-6">
                        <!-- Gender -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Gender <span class="text-danger">*</span></label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gender" id="male" value="Male" required>
                                    <label class="form-check-label" for="male">Male</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gender" id="female" value="Female">
                                    <label class="form-check-label" for="female">Female</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gender" id="other" value="Other">
                                    <label class="form-check-label" for="other">Other</label>
                                </div>
                            </div>
                        </div>


                        <!-- Class Selection -->
                        <div class="mb-3">
                            <label for="blood_group" class="form-label fw-bold">Blood Group<span class="text-danger">*</span></label>
                            <select class="form-select" id="blood_group" name="blood_group">
                                <option value="" disabled selected>Select Blood Group</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                            </select>
                        </div>

                        <!-- Mother's Name -->
                        <div class="mb-3">
                            <label for="mother_name" class="form-label fw-bold">Mother's Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" id="mother_name" name="mother_name" placeholder="Mother's full name" required>
                        </div>

                        <!-- Contact Information -->
                        <div class="mb-3">
                            <label for="guardian_phone" class="form-label fw-bold">Guardian Phone <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">+91</span>
                                <input type="tel" class="form-control form-control-lg" id="guardian_phone" name="guardian_phone" placeholder="10-digit mobile number" pattern="[0-9]{10}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="alternate_mobile" class="form-label fw-bold">Alternate Mobile Number</label>
                            <div class="input-group">
                                <span class="input-group-text">+91</span>
                                <input type="tel" class="form-control form-control-lg" id="alternate_mobile" name="alternate_mobile" placeholder="10-digit mobile number" pattern="[0-9]{10}">
                            </div>
                        </div>



                    </div>
                </div>

                <!-- Address (Full Width) -->
                <div class="mb-3">
                    <label for="address" class="form-label fw-bold">Permanent Address <span class="text-danger">*</span></label>
                    <textarea class="form-control form-control-lg" id="address" name="address" rows="3" placeholder="House No., Street, City, State, PIN Code" required></textarea>
                </div>

                <!-- Form Actions -->
                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <button type="submit" name="btn" class="btn btn-lg px-4 text-white" style="background-color: #9d0808;">Submit Application</button>
                </div>
            </form>
        </div>
    </div>
</div>
<style>
    .form-control-lg,
    .form-select-lg {
        padding: 0.75rem 1rem;
        font-size: 1.05rem;
    }

    .card {
        border-radius: 10px;
    }

    .card-header {
        border-radius: 10px 10px 0 0 !important;
    }

    .form-label {
        margin-bottom: 0.5rem;
    }
</style>


<?php include('footer.php') ?>