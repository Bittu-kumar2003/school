<?php include('header.php') ?>
<?php include('menu2.php') ?>
<style>
    :root {
        --primary-color: #9d0808;
        --primary-hover: #c20a0a;
        --secondary-color: #f8f9fa;
        --text-light: #ffffff;
        --text-dark: #212529;
        --text-muted: #6c757d;
        --box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }
    
    .vision-mission-section {
        position: relative;
        overflow: hidden;
        padding: 5rem 0;
    }
    
    .section-decoration {
        position: absolute;
        width: 300px;
        height: 300px;
        background: rgba(157, 8, 8, 0.03);
        border-radius: 50%;
        z-index: 0;
    }
    
    .decoration-1 {
        top: -150px;
        right: -150px;
    }
    
    .decoration-2 {
        bottom: -100px;
        left: -100px;
    }
    
    .vision-card {
        border-left: 4px solid var(--primary-color);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
    }
    
    .vision-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--box-shadow) !important;
    }
    
    .icon-box {
        width: 60px;
        height: 60px;
        background: rgba(157, 8, 8, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
    }
    
    .value-item {
        position: relative;
        padding-left: 1.75rem;
        margin-bottom: 1.25rem;
    }
    
    .value-item:before {
        content: "";
        position: absolute;
        left: 0;
        top: 0.5rem;
        width: 15px;
        height: 15px;
        background-color: var(--primary-color);
        border-radius: 50%;
    }
    
    /* Improved typography and spacing */
    .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        color: var(--primary-color);
    }
    
    .section-title span {
        color: var(--text-dark);
    }
    
    .title-divider {
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), var(--primary-hover));
        margin: 0 auto 2.5rem;
    }
    
    .card-title {
        font-size: 1.5rem;
        margin-bottom: 1.25rem;
        font-weight: 600;
    }
    
    .card-text {
        font-size: 1rem;
        line-height: 1.8;
        text-align: justify;
        color: var(--text-muted);
    }
    
    .values-container {
        padding: 2.5rem;
    }
    
    .values-title {
        font-size: 1.75rem;
        margin-bottom: 2rem;
        color: var(--primary-color);
    }
    
    .value-heading {
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }
    
    .value-description {
        font-size: 0.9rem;
        color: var(--text-muted);
    }
    
    @media (max-width: 768px) {
        .vision-mission-section {
            padding: 3rem 0;
        }
        
        .section-title {
            font-size: 2rem;
        }
        
        .values-container {
            padding: 1.5rem;
        }
        
        .vision-card {
            margin-bottom: 1.5rem;
        }
    }
</style>

<section class="vision-mission-section" style="background-color: var(--secondary-color);">
    <div class="section-decoration decoration-1"></div>
    <div class="section-decoration decoration-2"></div>
    
    <div class="container position-relative">
        <div class="text-center">
            <h1 class="section-title">Vision<span>&</span>Mission</h1>
            <div class="title-divider"></div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-lg-6">
                <div class="bg-white p-4 p-lg-5 vision-card shadow-sm rounded">
                    <div class="icon-box">
                        <i class="bi bi-eye-fill fs-3" style="color: var(--primary-color);"></i>
                    </div>
                    <h3 class="card-title">Our Vision</h3>
                    <p class="card-text">
                        At Holy Mission Girls School, we envision a transformative educational environment where every girl discovers her potential, embraces leadership, and develops the courage to shape her future. We strive to be a beacon of excellence that nurtures intellectually curious, socially responsible, and morally grounded young women.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="bg-white p-4 p-lg-5 vision-card shadow-sm rounded">
                    <div class="icon-box">
                        <i class="bi bi-bullseye fs-3" style="color: var(--primary-color);"></i>
                    </div>
                    <h3 class="card-title">Our Mission</h3>
                    <p class="card-text">
                        To provide holistic education that combines academic rigor with character development through innovative teaching, values-based learning, and personalized attention. We commit to fostering a supportive community where girls develop critical thinking, compassion, and confidence to thrive in an evolving world.
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white values-container rounded shadow-sm">
            <h3 class="values-title text-center">Our Core Values</h3>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="value-item">
                        <h4 class="value-heading">Empowerment</h4>
                        <p class="value-description">Cultivating self-confidence and leadership skills in every student</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="value-item">
                        <h4 class="value-heading">Excellence</h4>
                        <p class="value-description">Pursuing the highest standards in academics and character</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="value-item">
                        <h4 class="value-heading">Integrity</h4>
                        <p class="value-description">Building moral courage and ethical responsibility</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="value-item">
                        <h4 class="value-heading">Compassion</h4>
                        <p class="value-description">Fostering empathy and service to others</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="value-item">
                        <h4 class="value-heading">Innovation</h4>
                        <p class="value-description">Encouraging creative thinking and problem-solving</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="value-item">
                        <h4 class="value-heading">Community</h4>
                        <p class="value-description">Strengthening bonds between students, staff, and families</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('footer.php') ?>