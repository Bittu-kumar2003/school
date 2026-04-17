<?php include('header.php') ?>
<?php include('menu2.php') ?>

<style>
    :root {
        --primary-color: #9d0808;
        --primary-hover: #c20a0a;
        --secondary-color: #f8f9fa;
        --text-light: #ffffff;
        --text-dark: #212529;
    }

    /* Section Styling */
    .chairman-section {
        background-color: var(--secondary-color);
        padding: 60px 0;
    }

    .section-title {
        font-weight: 700;
        color: var(--primary-color);
        font-size: 2.2rem;
        position: relative;
        display: inline-block;
    }

    .section-title span {
        color: var(--text-dark);
    }

    .section-divider {
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), var(--primary-hover));
        margin: 12px auto 0;
        border-radius: 2px;
    }

    /* Card Styling */
    .chairman-card {
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .chairman-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
    }

    /* Image Styling */
    .chairman-img {
        max-height: 320px;
        border: 3px solid var(--primary-color);
        border-radius: 10px;
        transition: transform 0.3s ease;
    }

    .chairman-card:hover .chairman-img {
        transform: scale(1.03);
    }

    /* Text Styling */
    .chairman-text {
        text-align: justify;
        color: #555;
        line-height: 1.7;
        font-size: 1rem;
    }

    .chairman-sign {
        font-weight: 500;
        color: var(--primary-color);
        margin-top: 15px;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .section-title {
            font-size: 1.8rem;
        }
        .chairman-text {
            font-size: 0.95rem;
        }
        .chairman-img {
            max-height: 250px;
        }
    }
</style>

<section class="chairman-section">
    <div class="container">
        <!-- Title -->
        <div class="text-center mb-5">
            <h2 class="section-title">Chairman's <span>Message</span></h2>
            <div class="section-divider"></div>
        </div>

        <!-- Card -->
        <div class="row g-4 align-items-center chairman-card p-4">
            <!-- Image -->
            <div class="col-md-4 text-center">
                <img src="assets/image/about-img.png" alt="Chairman" class="img-fluid chairman-img">
            </div>

            <!-- Message -->
            <div class="col-md-8">
                <p class="chairman-text">
                    At Holy Mission Girls School, we believe that education helps shape a better future. Our goal is not only to teach subjects, but also to build confidence, discipline, and good values in every girl. Our teachers work with full dedication to guide and support each student. We want to give a safe and friendly environment where girls can learn, grow, and become strong individuals. With the support of parents, we are working to help each child reach her best potential. We are proud to provide a school that believes in honesty, hard work, and all-round development. Thank you for trusting us with your child’s future.
                </p>
                <p class="chairman-sign">
                    With warm regards,<br>
                    <span style="color: var(--text-dark);">Jagat Narayan Samajik Kalyan Samiti</span>
                </p>
            </div>
        </div>
    </div>
</section>

<?php include('footer.php') ?>
