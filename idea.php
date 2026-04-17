<?php include('header.php') ?>
<?php include('menu2.php') ?>
<style>
    :root {
        --primary-color: #9d0808;
        --primary-hover: #c20a0a;
        --secondary-color: #f8f9fa;
        --text-light: #ffffff;
        --text-dark: #212529;
        --transition: all 0.3s ease;
    }
    
    .creative-section {
        background-color: var(--secondary-color);
        overflow: hidden;
    }
    
    .section-heading {
        position: relative;
        padding-bottom: 20px;
        margin-bottom: 50px;
    }
    
    .section-heading:after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), var(--primary-hover));
    }
    
    .feature-card {
        transition: var(--transition);
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        height: 100%;
        background: white;
    }
    
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
    
    .feature-img {
        height: 250px;
        object-fit: cover;
        width: 100%;
        transition: var(--transition);
    }
    
    .feature-card:hover .feature-img {
        transform: scale(1.05);
    }
    
    .feature-icon {
        font-size: 1.5rem;
        color: var(--primary-color);
        margin-right: 10px;
    }
    
    .feature-list li {
        margin-bottom: 10px;
        display: flex;
        align-items: flex-start;
    }
    
    @media (max-width: 767.98px) {
        .section-heading:after {
            width: 60px;
        }
        
        .feature-img {
            height: 200px;
        }
        
        .reverse-mobile {
            flex-direction: column-reverse;
        }
    }
    
    .floating-shapes {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        pointer-events: none;
        z-index: 0;
        overflow: hidden;
    }
    
    .shape {
        position: absolute;
        opacity: 0.1;
    }
    
    .shape-1 {
        width: 150px;
        height: 150px;
        border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
        background: var(--primary-color);
        top: 10%;
        left: 5%;
        animation: float 8s ease-in-out infinite;
    }
    
    .shape-2 {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: var(--primary-hover);
        bottom: 15%;
        right: 10%;
        animation: float 6s ease-in-out infinite reverse;
    }
    
    @keyframes float {
        0% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(5deg); }
        100% { transform: translateY(0) rotate(0deg); }
    }
</style>

<section class="creative-section py-5 position-relative">
    <div class="floating-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
    </div>
    
    <div class="container position-relative" style="z-index: 1;">
        <!-- Section Heading -->
        <div class="text-center mb-5 section-heading">
            <h2 class="fw-bold mb-3" style="color: var(--primary-color);">Our <span style="color: #212529;">Creative Approach</span></h2>
            <p class="text-muted mt-3 px-3" style="max-width: 700px; margin: 0 auto;">
                At <strong>Holy Mission Girls School</strong>, creativity is at the heart of our teaching. We design our classrooms to be dynamic spaces where learning is driven by curiosity, imagination, and hands-on experience.
            </p>
        </div>

        <!-- Features in Card Layout -->
        <div class="row g-4">
            <!-- 1. Creative Teaching Strategies -->
            <div class="col-lg-4 col-md-6">
                <div class="feature-card h-100">
                    <img src="assets/image/creative.jpg" alt="Creative Teaching" class="feature-img">

                    <div class="p-4">
                        <h4 class="fw-semibold mb-3" style="color: var(--primary-color);">Creative Teaching Strategies</h4>
                        <p class="text-muted mb-3" style="text-align: justify;">
                            We go beyond textbooks. Our teachers use music, art, role play, storytelling, and group games to explain complex concepts in a simple and enjoyable way.
                        </p>
                        <ul class="feature-list text-muted ps-0 list-unstyled">
                            <li><i class="bi bi-lightbulb-fill feature-icon"></i>Interactive teaching methods</li>
                            <li><i class="bi bi-bookmark-star-fill feature-icon"></i>Storytelling and audio-visual tools</li>
                            <li><i class="bi bi-people-fill feature-icon"></i>Group learning and fun activities</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- 2. Imagination & Expression -->
            <div class="col-lg-4 col-md-6">
                <div class="feature-card h-100">
                    <img src="assets/image/idea2.jpg" alt="Creative Expression" class="feature-img">
                    <div class="p-4">
                        <h4 class="fw-semibold mb-3" style="color: var(--primary-color);">Imagination & Expression</h4>
                        <p class="text-muted mb-3" style="text-align: justify;">
                            Every child is encouraged to express ideas freely. Whether through writing, drawing, speech, or roleplay, we provide multiple platforms for expression and self-confidence.
                        </p>
                        <ul class="feature-list text-muted ps-0 list-unstyled">
                            <li><i class="bi bi-brush-fill feature-icon"></i>Painting, drama, and storytelling</li>
                            <li><i class="bi bi-mic-fill feature-icon"></i>Speech and creative writing</li>
                            <li><i class="bi bi-award-fill feature-icon"></i>Celebrating every student's creativity</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- 3. Innovation & Critical Thinking -->
            <div class="col-lg-4 col-md-6">
                <div class="feature-card h-100">
                    <img src="assets/image/idea4.jpg" alt="Critical Thinking" class="feature-img">
                    <div class="p-4">
                        <h4 class="fw-semibold mb-3" style="color: var(--primary-color);">Innovation & Critical Thinking</h4>
                        <p class="text-muted mb-3" style="text-align: justify;">
                            Our goal is not just to teach students what to think, but how to think. Through puzzles, design challenges, science experiments, and discussions, we help girls build problem-solving skills.
                        </p>
                        <ul class="feature-list text-muted ps-0 list-unstyled">
                            <li><i class="bi bi-cpu-fill feature-icon"></i>STEM-based creative challenges</li>
                            <li><i class="bi bi-puzzle-fill feature-icon"></i>Logical and creative puzzles</li>
                            <li><i class="bi bi-lightning-fill feature-icon"></i>Innovation workshops</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Testimonial Section -->
        <div class="row mt-5 align-items-center reverse-mobile">
            <div class="col-md-6 mb-4 mb-md-0">
                <div class="p-4 p-lg-5 bg-white rounded shadow-sm">
                    <div class="d-flex align-items-center mb-4">
                        <img src="assets/image/idea5.jpg" alt="Teacher" class="rounded-circle me-3" width="60" height="60">
                        <div>
                            <h5 class="mb-0" style="color: var(--primary-color);">Mrs. Sharma</h5>
                            <small class="text-muted">Art & Creativity Teacher</small>
                        </div>
                    </div>
                    <blockquote class="mb-0" style="font-style: italic; color: var(--text-dark);">
                        "At Holy Mission, we don't just teach art - we teach children to see the world creatively. The transformation in our students' confidence and expression is remarkable."
                    </blockquote>
                    <div class="mt-3" style="color:yellow;">

                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <h3 class="fw-bold mb-3" style="color:black">Why Creativity Matters</h3>
                <p class="text-muted" style="text-align: justify;">
                    In today's rapidly changing world, creative thinking is more important than ever. Our approach helps students develop:
                </p>
                <div class="row mt-4">
                    <div class="col-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background-color: var(--primary-color);">

                                <i class="bi bi-check-lg text-white"></i>
                            </div>
                            <span class="ms-2">Problem-solving skills</span>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;background-color: var(--primary-color);">
                                <i class="bi bi-check-lg text-white"></i>
                            </div>
                            <span class="ms-2">Confidence</span>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;background-color: var(--primary-color);">
                                <i class="bi bi-check-lg text-white"></i>
                            </div>
                            <span class="ms-2">Innovation</span>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;background-color: var(--primary-color);">
                                <i class="bi bi-check-lg text-white"></i>
                            </div>
                            <span class="ms-2">Adaptability</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('footer.php') ?>