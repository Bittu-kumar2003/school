<?php
include("connection.php");
if (isset($_POST['btn'])) {
    $name = trim($_POST['name']);
    $mobile = trim($_POST['mobile']);
    $email = trim($_POST['email']);
    $stmt = $conn->prepare("INSERT INTO enquiry (name, mobile, email) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $mobile, $email);
    $stmt->execute();
    if ($stmt) {
        echo "<script>alert('Your enquiry has been submitted');window.location.href='index.php';</script>";

        exit();
    } else {
        echo "<script>alert('Your enquiry has not been submitted');window.location.href='index.php';</script>";
        exit();
    }
    $stmt->close();
    $conn->close();
}
?>


<style>
    /* Vertical ENQUIRY Button */
    .vertical-enquiry-box {
        position: fixed;
        top: 50%;
        right: 0;
        transform: translateY(-50%);
        z-index: 9999;
    }

    .vertical-enquiry-link {
        display: flex;
        flex-direction: column;
        align-items: center;
        background-color: #9d0808;
        padding: 12px 10px;
        text-decoration: none;
        border-radius: 5px 0 0 5px;
        cursor: pointer;
    }

    .vertical-enquiry-link span {
        font-size: 12px;
        font-weight: bold;
        margin: 0.2px 0;
        font-family: Arial, sans-serif;
    }

    .vertical-enquiry-link .white {
        color: #ffffff;
    }

    /* Right-side Slide Form */
    .enquiry-form-container {
        display: none;
        position: fixed;
        top: 50%;
        right: 60px;
        /* distance from vertical button */
        transform: translateY(-50%);
        z-index: 99999;
    }

    .enquiry-form-box {
        background-color: #fff;
        padding: 20px 25px;
        border-radius: 10px;
        width: 260px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        position: relative;
    }

    .close-btn {
        position: absolute;
        top: 6px;
        right: 10px;
        font-size: 20px;
        color: #888;
        cursor: pointer;
    }

    .close-btn:hover {
        color: red;
    }

    .enquiry-form-box h5 {
        margin-top: 0;
        margin-bottom: 10px;
        color: #9d0808;
    }

    .enquiry-form-box form {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .enquiry-form-box input {
        padding: 7px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    .enquiry-form-box button {
        background-color: #9d0808;
        color: white;
        padding: 8px;
        border: none;
        border-radius: 4px;
        font-weight: bold;
        cursor: pointer;
    }

    .enquiry-form-box button:hover {
        background-color: #9d0808;
    }



    /* start scroll button with the help upward arrya */
    #scrollTopBtn {
        display: none;
        position: fixed;
        bottom: 30px;
        right: 20px;
        z-index: 9999;
        background-color: #9d0808;
        color: white;
        border: none;
        outline: none;
        border-radius: 50%;
        padding: 14px 16px;
        font-size: 20px;
        cursor: pointer;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
        transition: all 0.3s ease-in-out;
    }

    #scrollTopBtn:hover {
        background-color: #9d0808;
        transform: scale(1.1);
    }

    /* Optional fade-in animation */
    #scrollTopBtn.show {
        display: block;
        animation: fadeInUp 0.4s ease-out;
    }

    @keyframes fadeInUp {
        from {
            transform: translateY(30px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    /* Mobile adjustments */
    @media (max-width: 768px) {
        #scrollTopBtn {
            bottom: 80px;
            /* lift above fixed buttons */
            right: 15px;
            padding: 12px;
        }
    }

    /* stop scroll button with the help upward arrya */

    /* start style code social link */
    /* Container */
    .social-floating {
        position: fixed;
        left: 30px;
        bottom: 80px;
        z-index: 9999;
        display: flex;
        flex-direction: column-reverse;
        align-items: center;
        gap: 10px;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease;
    }

    /* Main button with floating animation */
    .social-main {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: #9d0808;
        color: #fff;
        font-size: 24px;
        border: none;
        cursor: pointer;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.2s ease;
        animation: floatY 3s ease-in-out infinite;
    }

    /* When visible */
    .social-floating.visible {
        opacity: 1;
        pointer-events: auto;
    }

    .social-main:hover {
        transform: scale(1.05);
    }

    /* Floating animation keyframes */
    @keyframes floatY {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-6px);
        }
    }

    /* Social list */
    .social-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
        pointer-events: none;
    }

    .social-item {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-decoration: none;
        font-size: 20px;
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.3s ease;
    }

    .wa {
        background: #25d366;
    }

    .fb {
        background: #1877f2;
    }

    .ig {
        background: linear-gradient(45deg, #feda75, #d62976, #962fbf, #4f5bd5);
    }

    .li {
        background: #0a66c2;
    }

    /* Desktop hover */
    @media (min-width: 769px) {
        .social-floating:hover .social-item {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }
    }

    /* Mobile open */
    .social-floating.open .social-item {
        opacity: 1;
        transform: translateY(0);
        pointer-events: auto;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .social-floating {
            left: 15px;
            bottom: 10px;
        }

        .social-main {
            width: 56px;
            height: 56px;
            font-size: 20px;
        }

        .social-item {
            width: 44px;
            height: 44px;
            font-size: 18px;
        }
    }

    @media (max-width: 480px) {
        .social-floating {
            left: 10px;
            bottom: 50px;
        }

        .social-main {
            width: 50px;
            height: 50px;
            font-size: 18px;
        }

        .social-item {
            width: 40px;
            height: 40px;
            font-size: 16px;
        }
    }

    /* stop style code whatsapps button */
</style>

<!-- Vertical Enquiry Button -->
<div class="vertical-enquiry-box">
    <div class="vertical-enquiry-link" onclick="openEnquiryForm()">
        <span class="white">E</span>
        <span class="white">N</span>
        <span class="white">Q</span>
        <span class="white">U</span>
        <span class="white">I</span>
        <span class="white">R</span>
        <span class="white">Y</span>
    </div>
</div>

<!-- Right-side Slide Enquiry Form -->
<div id="enquiryModal" class="enquiry-form-container">
    <div class="enquiry-form-box">
        <!-- <span class="close-btn" onclick="closeEnquiryForm()">&times;</span> -->
        <h5>Enquiry Form</h5>
        <form action="#" method="post">
            <label>Name</label>
            <input type="text" name="name" placeholder="Enter your name" required>

            <label>Mobile</label>
            <input type="tel" name="mobile" placeholder="Enter your mobile" required>


            <label>Email</label>
            <input type="email" name="email" placeholder="Enter your email" required>
            <button type="submit" name="btn">Submit</button>
        </form>
    </div>
</div>

<!-- Scroll to Top Button -->
<button id="scrollTopBtn" title="Go to Top">
    <i class="fas fa-chevron-up"></i>
</button>


<!-- WhatsApp Chat Floating Button -->
<!-- <div class="whatsapp-floating">
    <a href="https://wa.me/919470601112" target="_blank" class="whatsapp-btn" title="Chat with us">
        <i class="fab fa-whatsapp"></i>
        <span class="whatsapp-label">Chat with us</span>
    </a>
</div> -->
<!-- Social Chat Floating Button -->
<div class="social-floating">
    <button class="social-main" id="socialToggle">
        <i class="fas fa-share-alt"></i>
    </button>
    <div class="social-list">
        <a class="social-item wa" href="https://wa.me/919470601112" target="_blank"><i class="fab fa-whatsapp"></i></a>
        <a class="social-item fb" href="https://facebook.com/" target="_blank"><i class="fab fa-facebook-f"></i></a>
        <a class="social-item ig" href="https://instagram.com/" target="_blank"><i class="fab fa-instagram"></i></a>
        <a class="social-item li" href="https://linkedin.com/" target="_blank"><i class="fab fa-linkedin-in"></i></a>
    </div>
</div>




<script>
    // Below javascript code the enquiry button right side 
    const modal = document.getElementById("enquiryModal");
    const button = document.querySelector(".vertical-enquiry-link");

    // Toggle on enquiry button click
    button.addEventListener("click", function(e) {
        e.stopPropagation(); // Stop click from going to window
        modal.style.display = (modal.style.display === "block") ? "none" : "block";
    });

    // Close when clicking outside the form
    window.addEventListener("click", function(e) {
        if (!modal.contains(e.target) && e.target !== button && !button.contains(e.target)) {
            modal.style.display = "none";
        }
    });
    // Below javascript code the scroll top button
    const scrollTopBtn = document.getElementById("scrollTopBtn");

    window.addEventListener("scroll", () => {
        const triggerSection = document.querySelector(".testimonial-section");

        let show = false;
        if (!triggerSection) {
            show = window.scrollY > 300;
        } else {
            const sectionRect = triggerSection.getBoundingClientRect();
            const isInView = sectionRect.top <= window.innerHeight && sectionRect.bottom >= 0;
            show = isInView || window.scrollY > sectionRect.top + window.scrollY;
        }

        scrollTopBtn.classList.toggle("show", show);
    });

    scrollTopBtn.addEventListener("click", () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });



    //soical llnk
    document.addEventListener("DOMContentLoaded", () => {
  const socialFloating = document.querySelector('.social-floating');
  const portalContainer = document.querySelector('.school-portal-wrapper');

  function toggleSocialVisibility() {
    if (!portalContainer) {
      // No portal container found — always show the social button
      socialFloating.classList.add('visible');
      return;
    }

    const portalBottom = portalContainer.getBoundingClientRect().bottom;

    // Show only after scrolling past portal container
    if (portalBottom < 0) {
      socialFloating.classList.add('visible');
    } else {
      socialFloating.classList.remove('visible');
    }
  }

  window.addEventListener('scroll', toggleSocialVisibility);
  toggleSocialVisibility();

  const toggleBtn = document.getElementById('socialToggle');
  toggleBtn.addEventListener('click', () => {
    if (window.innerWidth <= 768) {
      socialFloating.classList.toggle('open');
    }
  });
});


</script>