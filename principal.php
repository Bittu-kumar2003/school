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
    .principal-section {
        background-color: var(--secondary-color);
        padding: 60px 0;
    }

    .section-title {
        font-weight: 700;
        color: var(--primary-color);
        font-size: 2.2rem;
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
    .principal-card {
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        padding: 2rem;
    }

    .principal-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
    }

    /* Image Styling */
    .principal-img {
        max-height: 320px;
        border: 3px solid var(--primary-color);
        border-radius: 10px;
        transition: transform 0.3s ease;
    }

    .principal-card:hover .principal-img {
        transform: scale(1.03);
    }

    /* Text Styling */
    .principal-text {
        text-align: justify;
        color: #555;
        line-height: 1.7;
        font-size: 1rem;
    }

    .principal-sign {
        font-weight: 500;
        color: var(--primary-color);
        margin-top: 15px;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .section-title {
            font-size: 1.8rem;
        }
        .principal-text {
            font-size: 0.95rem;
        }
        .principal-img {
            max-height: 250px;
        }
    }
</style>

<section class="principal-section">
    <div class="container">
        <!-- Title -->
        <div class="text-center mb-5">
            <h2 class="section-title">Principal's <span>Message</span></h2>
            <div class="section-divider"></div>
        </div>

        <!-- Card -->
        <div class="row g-4 align-items-center principal-card">
            <!-- Image -->
            <div class="col-md-4 text-center">
                <img src="assets/image/about-img.png" alt="Principal" class="img-fluid principal-img">
            </div>

            <!-- Message -->
            <div class="col-md-8">
                <p class="principal-text">
                    Welcome to Holy Mission Girls School. As the Principal, I feel proud to lead a team of dedicated teachers who work with care and passion to support every student. We believe that education is not only about marks, but about learning values, building confidence, and developing strong character. Our school offers a safe and friendly space where every girl can grow, ask questions, and express herself freely. We aim to shape students who are not just academically strong, but also kind, disciplined, and responsible. With the support of teachers, parents, and students, we continue to build a school that prepares girls for a successful and meaningful life.
                </p>
                <p class="principal-sign">
                    Sincerely,<br>
                    <span style="color: var(--text-dark);">Principal</span>
                </p>
            </div>
        </div>
    </div>
</section>

<?php include('footer.php') ?>
