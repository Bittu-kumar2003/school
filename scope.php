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
    
    .curriculum-hero {
        background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/image/about-img.png');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 6rem 0;
        text-align: center;
    }
    
    .section-title {
        position: relative;
        padding-bottom: 15px;
        margin-bottom: 30px;
    }
    
    .section-title:after {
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
        background: white;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        transition: var(--transition);
        height: 100%;
        border-left: 4px solid var(--primary-color);
    }
    
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }
    
    .feature-icon {
        font-size: 2.5rem;
        color: var(--primary-color);
        margin-bottom: 20px;
    }
    
    .img-container {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }
    
    .img-container img {
        transition: var(--transition);
    }
    
    .img-container:hover img {
        transform: scale(1.05);
    }
    
    @media (max-width: 768px) {
        .curriculum-hero {
            padding: 4rem 0;
        }
        
        .feature-card {
            margin-bottom: 20px;
        }
    }
</style>

<!-- Hero Section -->
<section class="curriculum-hero">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Our Comprehensive Curriculum</h1>
        <p class="lead mx-auto" style="max-width: 700px;">
            Holistic education that nurtures academic excellence, creativity, and life skills
        </p>
    </div>
</section>

<!-- Academic Excellence Section -->
<section class="py-5" style="background-color: var(--secondary-color);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title fw-bold" style="color: #212529;">Academic Excellence</h2>
            <p class="text-muted mx-auto" style="max-width: 700px;">
                At Holy Mission Girls School, we believe in a well-balanced education system that builds a strong academic foundation and nurtures creativity in every student.
            </p>
        </div>

        <div class="row g-4 align-items-center mb-5">
            <!-- Image -->
            <div class="col-lg-6">
                <div class="img-container">
                    <img src="assets/image/school2.jpg" alt="Students learning in classroom" class="img-fluid">
                </div>
            </div>

            <!-- Content -->
            <div class="col-lg-6">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-book-half"></i>
                            </div>
                            <h4>Core Subjects</h4>
                            <p class="text-muted">Mathematics, Science, English, and Social Studies taught with interactive methods.</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-translate"></i>
                            </div>
                            <h4>Language Development</h4>
                            <p class="text-muted">Emphasis on English proficiency and optional regional language studies.</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-lightbulb"></i>
                            </div>
                            <h4>Critical Thinking</h4>
                            <p class="text-muted">Problem-solving and analytical skills integrated across all subjects.</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-palette"></i>
                            </div>
                            <h4>Creative Arts</h4>
                            <p class="text-muted">Art, music, and dance to promote expression and imagination.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Life Skills Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title fw-bold" style="color: #212529;">Skills Beyond Classrooms</h2>
            <p class="text-muted mx-auto" style="max-width: 700px;">
                We aim to prepare our students for life with essential values, skills, and exposure that go beyond academics.
            </p>
        </div>

        <div class="row g-4 align-items-center">
            <!-- Content -->
            <div class="col-lg-6">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-people"></i>
                            </div>
                            <h4>Life Skills</h4>
                            <p class="text-muted">Discipline, teamwork, leadership, and communication development.</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-trophy"></i>
                            </div>
                            <h4>Sports & Activities</h4>
                            <p class="text-muted">Regular sports, yoga, and cultural programs for holistic growth.</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-laptop"></i>
                            </div>
                            <h4>Technology</h4>
                            <p class="text-muted">Smart classes, computer education, and basic coding curriculum.</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-heart"></i>
                            </div>
                            <h4>Values Education</h4>
                            <p class="text-muted">Moral and ethical development through practical life lessons.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Image -->
            <div class="col-lg-6">
                <div class="img-container">
                    <img src="assets/image/school6.jpg" alt="Students discussing project" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Assessment Section -->
<section class="py-5" style="background-color: var(--secondary-color);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title fw-bold" style="color: #212529;">Holistic Assessment</h2>
            <p class="text-muted mx-auto" style="max-width: 700px;">
                Our evaluation system measures more than just academic performance.
            </p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="bi bi-clipboard-data"></i>
                    </div>
                    <h4>Continuous Evaluation</h4>
                    <p class="text-muted">Regular assessments to track progress and provide timely support.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="bi bi-star"></i>
                    </div>
                    <h4>Skill-Based Grading</h4>
                    <p class="text-muted">Evaluation of creative, analytical, and practical application skills.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="bi bi-emoji-smile"></i>
                    </div>
                    <h4>Parent-Teacher Collaboration</h4>
                    <p class="text-muted">Regular feedback sessions to support each student's unique journey.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include('footer.php') ?>