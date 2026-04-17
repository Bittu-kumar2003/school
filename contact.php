<?php
ob_start();                  // Start output buffering
// session_start();             // Start session (optional - for flash messages)
include('menu2.php');
include 'connection.php';           // Your DB connection file (use mysqli connection as $conn)

if (isset($_POST['btn'])) {
    // Step 1: Sanitize inputs
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    // Step 2: Check for duplicate message using email and message
    $check = $conn->prepare("SELECT id FROM contact WHERE email = ? AND message = ?");
    $check->bind_param("ss", $email, $message);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $check->close();
        echo "<script>alert('Change the Email and Message'); window.location.href='contact.php';</script>";
        exit();
    }

    $check->close();

    // Step 3: Insert new message using prepared statement
    $stmt = $conn->prepare("INSERT INTO contact (name, email, mobile, subject, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiss", $name, $email, $phone, $subject, $message);

    if ($stmt->execute()) {
        $stmt->close();
        echo "<script>alert('Message sent successfully.'); window.location.href='contact.php';</script>";
        exit();
    } else {
        $stmt->close();
        echo "<script>alert('Something went wrong. Please try again.'); window.location.href='contact.php';</script>";
        exit();
    }
}

ob_end_flush(); // Send all output at once (end buffering)
?>






<style>
    :root {
        --primary-color: #9d0808;
        --primary-hover: #c20a0a;
        --secondary-color: #f8f9fa;
        --text-light: #ffffff;
        --text-dark: #212529;
    }
</style>
<section class="py-5" style="background-color: var(--secondary-color);">
    <div class="container">
        <!-- Section Title -->
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3" style="color: var(--primary-color);">Get <span style="color: #212529;">In Touch</span></h2>
            <div class="mx-auto" style="width: 80px; height: 4px; background: linear-gradient(90deg, var(--primary-color), var(--primary-hover));"></div>
        </div>

        <div class="row g-4 align-items-stretch">
            <!-- Contact Information -->
            <div class="col-lg-5">
                <div class="bg-white p-4 shadow-sm rounded h-100 d-flex flex-column">
                    <h5 class="fw-semibold mb-4" style="color: var(--primary-color);">Contact Information</h5>

                    <!-- Address -->
                    <div class="d-flex mb-3">
                        <div class="me-3">
                            <i class="bi bi-geo-alt-fill fs-4" style="color: var(--primary-color);"></i>
                        </div>
                        <div>
                            <h6 class="fw-medium mb-1">Address</h6>
                            <p class="text-muted mb-0">Scantt Road, Khagual,<br>Patna, Bihar – 801105</p>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="d-flex mb-3">
                        <div class="me-3">
                            <i class="bi bi-telephone-fill fs-4" style="color: var(--primary-color);"></i>
                        </div>
                        <div>
                            <h6 class="fw-medium mb-1">Phone</h6>
                            <p class="text-muted mb-0">
                                <a href="tel:+919470601112" class="text-decoration-none text-muted">+91 9470601112</a>
                            </p>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="d-flex mb-3">
                        <div class="me-3">
                            <i class="bi bi-envelope-fill fs-4" style="color: var(--primary-color);"></i>
                        </div>
                        <div>
                            <h6 class="fw-medium mb-1">Email</h6>
                            <p class="text-muted mb-0">
                                <a href="mailto:letstalk@parksoft.co.in" class="text-decoration-none text-muted">letstalk@parksoft.co.in</a>
                            </p>
                        </div>
                    </div>

                    <!-- Office Hours -->
                    <div class="d-flex">
                        <div class="me-3">
                            <i class="bi bi-clock-fill fs-4" style="color: var(--primary-color);"></i>
                        </div>
                        <div>
                            <h6 class="fw-medium mb-1">Office Hours</h6>
                            <p class="text-muted mb-0">Monday - Saturday<br>9:00 AM to 4:00 PM</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="bg-white p-4 shadow-sm rounded h-100 d-flex flex-column">
                    <h5 class="fw-semibold mb-4" style="color: var(--primary-color);">Send Us a Message</h5>

                    <form action="#" method="POST" class="flex-grow-1 d-flex flex-column justify-content-between">
                        <div class="row g-3">
                            <!-- Name -->
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Your Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" placeholder="Enter your name" required>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Your Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" name="phone" placeholder="Enter your phone" required>
                            </div>

                            <!-- Subject -->
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Subject</label>
                                <select class="form-select" name="subject">
                                    <option value="Admission Inquiry">Admission Inquiry</option>
                                    <option value="General Inquiry">General Inquiry</option>
                                    <option value="Feedback">Feedback</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <!-- Message -->
                            <div class="col-12">
                                <label class="form-label fw-medium">Message <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="message" rows="5" placeholder="Type your message here..." required></textarea>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="mt-4">
                            <button type="submit" name="btn" class="btn" style="background-color: var(--primary-color); color: var(--text-light);">

                                <i class="bi bi-send-fill me-2"></i> Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>





<?php include('footer.php') ?>