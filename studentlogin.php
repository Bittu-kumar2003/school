<?php include('header.php') ?>
<?php include('menu2.php') ?>

<!-- Student Login Section -->
<style>
    /* Section Styling */
    .student-login-section {
        position: relative;
        padding: 80px 20px;
        background: linear-gradient(135deg, #f0f9ff, #cbebff);
        text-align: center;
        overflow: hidden;
    }

    .student-login-section h2 {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 40px;
        color: #0d47a1;
        position: relative;
        z-index: 2;
    }

    /* Circle Buttons */
    .circle-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        width: 140px;
        height: 140px;
        border-radius: 50%;
        font-size: 20px;
        font-weight: bold;
        text-decoration: none;
        color: white;
        margin: 20px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        z-index: 2;
    }
    .circle-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.3);
    }

    .btn-erp {
        background: #9d0808;

    }
    .btn-back {
        background: #28a745;
        font-size: 16px;
        text-align: center;
        line-height: 1.2;
        padding: 10px;
    }

    /* Parents Message */
    .parents-msg {
        font-size: 18px;
        color: #333;
        margin-top: 30px;
        position: relative;
        z-index: 2;
    }
    .parents-msg a {
        color: #007bff;
        text-decoration: none;
    }
    .parents-msg a:hover {
        text-decoration: underline;
    }

    /* Background Animated Shapes */
    .shape {
        position: absolute;
        opacity: 0.2;
        animation: float 12s infinite ease-in-out;
    }

    .circle-shape {
        width: 100px;
        height: 100px;
        background: #007bff;
        border-radius: 50%;
        top: 10%;
        left: 10%;
    }

    .triangle-shape {
        width: 0;
        height: 0;
        border-left: 60px solid transparent;
        border-right: 60px solid transparent;
        border-bottom: 100px solid #ff5722;
        top: 70%;
        left: 20%;
        animation-delay: 3s;
    }

    .square-shape {
        width: 80px;
        height: 80px;
        background: #ffc107;
        top: 40%;
        right: 15%;
        animation-delay: 6s;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-30px) rotate(15deg); }
    }

    @media(max-width: 600px) {
        .circle-btn {
            width: 110px;
            height: 110px;
            font-size: 16px;
        }
    }
</style>
<section class="student-login-section">
    <!-- Background Shapes -->
    <div class="shape circle-shape"></div>
    <div class="shape triangle-shape"></div>
    <div class="shape square-shape"></div>

    <!-- Heading -->
    <h2>Student Login</h2>

    <!-- Buttons -->
    <a href="erp-login.php" class="circle-btn btn-erp">ERP Portal</a>

    <a href="index.php" class="circle-btn btn-back">Back<br>Website</a>

    <!-- Parents Message -->
    <p class="parents-msg">
        For parents’ queries, please mail us at 
        <a href="mailto:letstalk@parksoft.co.in">holymission@school.co.in</a>
    </p>
</section>
<?php include('footer.php') ?>
