<?php include('header.php') ?>
<?php include('menu2.php') ?>
<style>
    :root {
        --primary-color: #9d0808;
        --primary-hover: #c20a0a;
        --secondary-color: #f8f9fa;
        --text-dark: #212529;
    }

    .divider {
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), var(--primary-hover));
        margin: 1rem auto 2rem;
    }

    .classroom-img {
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
        max-width: 100%;
        height: auto;
    }

    .classroom-img:hover {
        transform: scale(1.02);
    }

    .feature-box {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        height: 100%;
        transition: all 0.3s ease;
    }

    .feature-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .feature-icon {
        font-size: 2rem;
        color: var(--primary-color);
        margin-bottom: 1rem;
    }

    .library-notice {
        background: rgba(157, 8, 8, 0.05);
        border-radius: 8px;
        padding: 1.5rem;
        margin-top: 3rem;
        border-left: 4px solid var(--primary-color);
    }

    .message-section {
        background-color: white;
        border-radius: 8px;
        padding: 2rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        margin: 3rem 0;
    }

    /* Responsive adjustments */
    @media (max-width: 767.98px) {
        .divider {
            margin: 0.5rem auto 1.5rem;
        }

        .feature-box {
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .library-notice {
            margin-top: 2rem;
            padding: 1rem;
        }

        .ps-lg-4 {
            padding-left: 0 !important;
            margin-top: 1.5rem;
        }

        .message-section {
            padding: 1.5rem;
            margin: 2rem 0;
        }
    }

    @media (min-width: 768px) and (max-width: 991.98px) {
        .feature-box {
            padding: 1.25rem;
        }
    }
</style>

<section class="py-5" style="background-color: var(--secondary-color);">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="fw-bold" style="color: var(--primary-color);">Our School Classrooms</h2>
            <div class="divider"></div>
            <p class="text-muted">An ideal learning environment for girls' complete development</p>
        </div>

        <div class="row g-4 align-items-center mb-5">
            <div class="col-lg-6">
                <img src="assets/image/classroom.jpg" alt="Our Classrooms" class="img-fluid classroom-img w-100">
            </div>
            <div class="col-lg-6">
                <div class="ps-lg-4">
                    <h3 style="color: var(--primary-color);">Well-Equipped Classrooms</h3>
                    <p class="text-muted" style="text-align: justify;">
                        At Holy Mission Girls School, our classrooms are spacious, airy, and filled with natural light. Each classroom features:
                    </p>
                    <div class="row mt-4">
                        <!-- <div class="col-md-6 mb-3">
              <div class="feature-box text-center">
                <div class="feature-icon">
                  <i class="bi bi-chalkboard"></i>
                </div>
                <h5>Large Blackboards</h5>
                <p class="text-muted small">High-quality blackboards for clear writing</p>
              </div>
            </div> -->
                        <div class="col-md-6 mb-3">
                            <div class="feature-box text-center">
                                <div class="feature-icon">
                                    <i class="bi bi-people-fill"></i>
                                </div>
                                <h5>Proper Seating</h5>
                                <p class="text-muted small">Comfortable benches and desk arrangements</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="feature-box text-center">
                                <div class="feature-icon">
                                    <i class="bi bi-lightbulb"></i>
                                </div>
                                <h5>Ample Lighting</h5>
                                <p class="text-muted small">Natural and artificial lighting for better visibility</p>
                            </div>
                        </div>
                        <!-- <div class="col-md-6 mb-3">
              <div class="feature-box text-center">
                <div class="feature-icon">
                  <i class="bi bi-fan"></i>
                </div>
                <h5>Ventilation</h5>
                <p class="text-muted small">Proper airflow for comfortable learning</p>
              </div>
            </div> -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Teaching Methodology -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="bg-white p-4 rounded shadow-sm">
                    <h3 class="text-center mb-4" style="color: var(--primary-color);">Our Teaching Methods</h3>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-1-circle-fill me-3" style="color: var(--primary-color); font-size: 1.5rem;"></i>
                                <div>
                                    <h5>Traditional Teaching</h5>
                                    <p class="text-muted small">Chalk-and-talk method with memorization techniques</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-2-circle-fill me-3" style="color: var(--primary-color); font-size: 1.5rem;"></i>
                                <div>
                                    <h5>Moral Education</h5>
                                    <p class="text-muted small">Daily prayers and moral story sessions</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-3-circle-fill me-3" style="color: var(--primary-color); font-size: 1.5rem;"></i>
                                <div>
                                    <h5>Practical Knowledge</h5>
                                    <p class="text-muted small">Real-life examples and practical applications</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Message Section -->
        <div class="message-section">
            <div class="row align-items-center">
                <div class="col-md-3 text-center mb-4 mb-md-0">
                    <img src="assets/image/idea5.jpg" alt="Principal"
                        style="width: 180px; height: 200px; object-fit: contain; border: 3px solid var(--primary-color); border-radius: 0;">

                </div>
                <div class="col-md-9">
                    <h3 style="color: var(--primary-color);">Message from Principal</h3>
                    <div class="divider" style="margin: 0.5rem 0 1.5rem;"></div>
                    <p class="text-muted" style="text-align: justify;">
                        "At Holy Mission Girls School, we believe that the classroom environment plays a crucial role in shaping young minds. Our well-maintained classrooms are designed to provide a comfortable and stimulating atmosphere for learning. We combine traditional teaching methods with modern approaches to ensure our students receive a balanced education that prepares them for future challenges."
                    </p>
                    <!-- <p class="text-muted mb-0 fw-bold">- Mrs. Isha Sharma, Principal</p> -->
                </div>
            </div>
        </div>


        <!-- Simple Library Notice -->
        <div class="library-notice">
            <div class="row align-items-center">
                <div class="col-md-3 text-center mb-3 mb-md-0">
                    <i class="bi bi-book-half" style="font-size: 3rem; color: var(--primary-color);"></i>
                </div>
                <div class="col-md-9">
                    <h4 style="color: var(--primary-color);">School Library</h4>
                    <p class="text-muted mb-0">Our school maintains a basic library where students can access textbooks and reference books under teacher supervision during designated hours. The library is open every school day from 9:00 AM to 3:00 PM.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('footer.php') ?>