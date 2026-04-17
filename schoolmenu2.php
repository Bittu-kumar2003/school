<!-- <style>
.message-image {
  flex: 1 1 400px;
  text-align: center;
  padding: 60px;
}

.message-image img {
  max-width: 100%;
  height: auto;
  border-radius: 12px;
  border: 6px solidrgb(18, 3, 3); 
  box-shadow: 0 6px 18px rgba(9, 3, 3, 0.15);
  /* /* transition: transform 0.3s ease, box-shadow 0.3s ease; */
}

.message-image img:hover {
  transform: scale(1.03);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
}
</style> -->

<div class="school-portal-wrapper">
    <!-- New Heading Section -->
    <div class="portal-heading-section">
        <div class="heading-decoration">
            <span class="deco-line"></span>
            <span class="deco-circle"></span>
            <span class="deco-line"></span>
        </div>
        <h2 class="portal-main-heading">
            <span class="heading-highlight">School</span> Management Portal
        </h2>
        <p class="portal-subheading">Empowering education through technology</p>
    </div>

    <!-- Main Container (your existing left-right layout) -->
    <div class="school-portal-container">
        <!-- Left Side - Message Panel -->
        <div class="message-panel">
            <div class="row-container">
                <!-- Right Image -->
                <!-- <div class="message-image">
                    <img src="assets/image/schoolmanagement3.jpg" alt="Portal Illustration">
                </div> -->
                <div class="message-content">
                    <h1>School Services Portal</h1>
                    <p class="highlight-text">Everything you need in one place</p>
                    <p>Access all school management services through our integrated platform designed for students, parents and staff members.</p>

                    <div class="features-list">
                        <div class="feature-item">
                            <span class="feature-icon">✓</span>
                            <span>Secure access</span>
                        </div>
                        <div class="feature-item">
                            <span class="feature-icon">✓</span>
                            <span>24/7 availability</span>
                        </div>
                        <div class="feature-item">
                            <span class="feature-icon">✓</span>
                            <span>Mobile friendly</span>
                        </div>
                    </div>

                    <button class="primary-btn">
                        Explore All Services
                        <span class="btn-arrow">→</span>
                    </button>
                </div>
            </div>
        </div>
        <!-- Right Side - Cards Grid -->
        <div class="cards-grid">
            <!-- Card 1 -->
            <div class="service-card">
                <div class="card-icon" style="background: #E3F2FD;">
                    <span>📊</span>
                </div>
                <h3>Attendance</h3>
                <p>Track daily attendance records and reports</p>
                <button class="card-btn">View Dashboard</button>
            </div>

            <!-- Card 2 -->
            <div class="service-card">
                <div class="card-icon" style="background: #E8F5E9;">
                    <span>🎓</span>
                </div>
                <h3>Admissions</h3>
                <p>Complete the enrollment process online</p>
                <button class="card-btn">Start Application</button>
            </div>

            <!-- Card 3 -->
            <div class="service-card">
                <div class="card-icon" style="background: #FFF8E1;">
                    <span>💰</span>
                </div>
                <h3>Fee Payment</h3>
                <p>Secure online payment gateway</p>
                <button class="card-btn">Pay Fees</button>
            </div>

            <!-- Card 4 -->
            <div class="service-card">
                <div class="card-icon" style="background: #F3E5F5;">
                    <span>📝</span>
                </div>
                <h3>Exam Forms</h3>
                <p>Submit examination applications</p>
                <button class="card-btn">Access Forms</button>
            </div>

            <!-- Card 5 -->
            <div class="service-card">
                <div class="card-icon" style="background: #E0F7FA;">
                    <span>🏆</span>
                </div>
                <h3>Results</h3>
                <p>Check and download academic results</p>
                <button class="card-btn">View Results</button>
            </div>

            <!-- Card 6 -->
            <div class="service-card">
                <div class="card-icon" style="background: #FFEBEE;">
                    <span>📷</span>
                </div>
                <h3>Gallery</h3>
                <p>Explore school events and activities</p>
                <button class="card-btn">Browse Photos</button>
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --primary-color: #9d0808;
        --primary-hover: #c20a0a;
        --secondary-color: #f8f9fa;
        --text-light: #ffffff;
        --text-dark: #212529;
    }

    /* New Heading Styles */
    .school-portal-wrapper {
        max-width: 1500px;
        margin: 0 auto;
        padding: 20px;
    }

    .portal-heading-section {
        text-align: center;
        margin-bottom: 40px;
        position: relative;
    }

    .heading-decoration {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
    }

    .deco-line {
        display: inline-block;
        width: 50px;
        height: 2px;
        background: var(--primary-color);
        opacity: 0.5;
    }

    .deco-circle {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: var(--primary-color);
        margin: 0 10px;
    }

    .portal-main-heading {
        font-size: 2.5rem;
        color: var(--text-dark);
        margin-bottom: 10px;
        font-weight: 700;
        line-height: 1.2;
    }

    .heading-highlight {
        color: var(--primary-color);
        ;
        position: relative;
        display: inline-block;
    }

    .heading-highlight:after {
        content: '';
        position: absolute;
        bottom: 5px;
        left: 0;
        width: 100%;
        height: 8px;
        background: rgba(52, 152, 219, 0.2);
        z-index: -1;
        border-radius: 4px;
    }

    .portal-subheading {
        font-size: 1.2rem;
        color: #7f8c8d;
        max-width: 600px;
        margin: 0 auto;
    }

    /* Existing styles (with some adjustments) */
    .school-portal-container {
        display: flex;
        background: white;
        border-radius: 16px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .message-panel {
        flex: 1;
        padding: 40px;
        background: linear-gradient(135deg, var(--secondary-color) 0%, #e9ecef 100%);
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .message-content h1 {
        font-size: 2rem;
        color: var(--text-dark);
        margin-bottom: 15px;
        line-height: 1.3;
    }

    .highlight-text {
        color: var(--primary-color);
        font-weight: 600;
        margin-bottom: 20px;
        font-size: 1.1rem;
    }

    .message-content p {
        color: #5a6a7e;
        line-height: 1.6;
        margin-bottom: 25px;
    }

    .features-list {
        margin: 25px 0;
    }

    .feature-item {
        display: flex;
        align-items: center;
        margin-bottom: 12px;
        color: #5a6a7e;
    }

    .feature-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        background: var(--primary-color);
        color: var(--text-light);
        border-radius: 50%;
        margin-right: 10px;
        font-size: 12px;
    }

    .primary-btn {
        padding: 12px 24px;
        background: var(--primary-color);
        color: var(--text-light);
        border: none;
        border-radius: 8px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 10px;
    }

    .primary-btn:hover {
        background: var(--primary-hover);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(41, 128, 185, 0.3);
    }

    .btn-arrow {
        margin-left: 8px;
        transition: transform 0.3s ease;
    }

    .primary-btn:hover .btn-arrow {
        transform: translateX(3px);
    }

    .cards-grid {
        flex: 1.2;
        padding: 30px;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        grid-template-rows: repeat(3, 1fr);
        gap: 20px;
    }

    .service-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        border: 1px solid #e0e6ed;
    }

    .service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .card-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        font-size: 28px;
    }

    .service-card h3 {
        font-size: 1.2rem;
        color: var(--text-dark);
        ;
        margin-bottom: 12px;
    }

    .service-card p {
        color: #6c757d;
        font-size: 0.95rem;
        line-height: 1.5;
        margin-bottom: 20px;
    }

    .card-btn {
        padding: 8px 16px;
        background: var(--secondary-color);
        ;
        color: var(--primary-color);
        border: 1px solid #dee2e6;
        border-radius: 6px;
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .card-btn:hover {
        background: var(--primary-color);
        color: var(--text-light);
        border-color: var(--primary-color);
    }

    /* Responsive Design */
    @media (max-width: 992px) {
        .school-portal-container {
            flex-direction: column;
        }

        .cards-grid {
            grid-template-columns: repeat(3, 1fr);
            grid-template-rows: repeat(2, 1fr);
        }

        .portal-main-heading {
            font-size: 2.2rem;
        }
    }

    @media (max-width: 768px) {
        .cards-grid {
            grid-template-columns: repeat(2, 1fr);
            grid-template-rows: repeat(3, 1fr);
        }

        .portal-main-heading {
            font-size: 2rem;
        }
    }

    @media (max-width: 576px) {

        .message-panel,
        .cards-grid {
            padding: 25px;
        }

        .cards-grid {
            grid-template-columns: 1fr;
        }

        .portal-main-heading {
            font-size: 1.8rem;
        }

        .portal-subheading {
            font-size: 1rem;
        }
    }
</style>