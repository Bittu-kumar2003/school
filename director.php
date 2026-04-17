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
    .director-section {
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
    .director-card {
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        padding: 2rem;
    }

    .director-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
    }

    /* Image Styling */
    .director-img {
        max-height: 320px;
        border: 3px solid var(--primary-color);
        border-radius: 10px;
        transition: transform 0.3s ease;
    }

    .director-card:hover .director-img {
        transform: scale(1.03);
    }

    /* Text Styling */
    .director-text {
        text-align: justify;
        color: #555;
        line-height: 1.7;
        font-size: 1rem;
    }

    .director-sign {
        font-weight: 500;
        color: var(--primary-color);
        margin-top: 15px;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .section-title {
            font-size: 1.8rem;
        }
        .director-text {
            font-size: 0.95rem;
        }
        .director-img {
            max-height: 250px;
        }
    }
</style>

<section class="director-section">
    <div class="container">
        <!-- Title -->
        <div class="text-center mb-5">
            <h2 class="section-title">Director's <span>Message</span></h2>
            <div class="section-divider"></div>
        </div>

        <!-- Card -->
        <div class="row g-4 align-items-center director-card">
            <!-- Image -->
            <div class="col-md-4 text-center">
                <img src="assets/image/about-img.png" alt="Director" class="img-fluid director-img">
            </div>

            <!-- Message -->
            <div class="col-md-8">
                <p class="director-text">
                    At Holy Mission Girls School, we believe that every child is unique and full of potential. As the Director, my focus is to provide an environment where learning is joyful, discipline is respected, and values are taught with care. Our school is not only a place for education but also a space where young girls learn to become confident, responsible, and kind individuals. We work closely with our teachers and parents to give students the support they need in every step of their journey. Our goal is to help each child succeed not just in academics, but in life. Together, we are building a future that is strong, bright, and full of hope.
                </p>
                <p class="director-sign">
                    With best wishes,<br>
                    <span style="color: var(--text-dark);">Director</span>
                </p>
            </div>
        </div>
    </div>
</section>

<?php include('footer.php') ?>
