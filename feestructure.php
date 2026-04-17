<?php include('header.php') ?>
<?php include('menu2.php') ?>

<style>
    :root {
        --primary-color: #9d0808;
        --primary-hover: #c20a0a;
        --secondary-color: #f8f9fa;
        --text-dark: #212529;
        --text-light: #ffffff;
    }

    /* Section Styling */
    .guidelines-section {
        background-color: var(--secondary-color);
        padding: 60px 0;
    }

    /* Heading */
    .section-heading h2 {
        font-weight: 700;
        font-size: 2rem;
    }
    .section-heading p {
        max-width: 600px;
        margin: auto;
        font-size: 1rem;
    }
    .heading-underline {
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), var(--primary-hover));
        margin: 10px auto 20px;
        border-radius: 2px;
    }

    /* Card */
    .guidelines-card {
        background: var(--text-light);
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .guidelines-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
    }

    /* List Items */
    .guideline-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding-bottom: 12px;
        margin-bottom: 12px;
        border-bottom: 1px solid #e9ecef;
    }
    .guideline-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    .guideline-badge {
        background-color: var(--primary-color);
        color: #fff;
        border-radius: 50%;
        min-width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.9rem;
        flex-shrink: 0;
    }
    .guideline-text {
        font-size: 0.95rem;
        color: var(--text-dark);
        line-height: 1.5;
    }

    /* Info Note */
    .info-note {
        font-size: 0.85rem;
        color: #6c757d;
        margin-top: 15px;
        text-align: center;
    }

    /* Responsive */
    @media (max-width: 576px) {
        .section-heading h2 {
            font-size: 1.5rem;
        }
        .guideline-text {
            font-size: 0.9rem;
        }
    }
</style>

<section class="guidelines-section">
    <div class="container d-flex justify-content-center">
        <div class="col-lg-8">
            
            <!-- Heading -->
            <div class="section-heading text-center mb-5">
                <h2 style="color: var(--primary-color);">
                    Fee Structure <span style="color: var(--text-dark);">Guidelines</span>
                </h2>
                <div class="heading-underline"></div>
                <p class="text-muted">
                    Important policies regarding fee payment at our institution to ensure smooth and transparent transactions.
                </p>
            </div>

            <!-- Guidelines Card -->
            <div class="guidelines-card">
                <div class="guideline-item">
                    <span class="guideline-badge">1</span>
                    <div class="guideline-text">All fees must be paid by the <strong>7<sup>th</sup> of every month</strong>. Late payment may incur penalties.</div>
                </div>
                <div class="guideline-item">
                    <span class="guideline-badge">2</span>
                    <div class="guideline-text">Admission and Registration Fees are <strong>one-time and non-refundable</strong> charges.</div>
                </div>
                <div class="guideline-item">
                    <span class="guideline-badge">3</span>
                    <div class="guideline-text">Annual charges are payable <strong>at the beginning of each academic year</strong>.</div>
                </div>
                <div class="guideline-item">
                    <span class="guideline-badge">4</span>
                    <div class="guideline-text">Tuition Fees can be paid either <strong>monthly or quarterly</strong>, based on the selected payment plan.</div>
                </div>
                <div class="guideline-item">
                    <span class="guideline-badge">5</span>
                    <div class="guideline-text">Transport Fees (where applicable) are determined by route distance and payable with tuition fees.</div>
                </div>
                <div class="guideline-item">
                    <span class="guideline-badge">6</span>
                    <div class="guideline-text">Payments can be made via <strong>online transfer</strong>, bank deposit, or at the school office.</div>
                </div>
                <div class="guideline-item">
                    <span class="guideline-badge">7</span>
                    <div class="guideline-text">Fees are non-refundable in case of student withdrawal or absence.</div>
                </div>
                <div class="guideline-item">
                    <span class="guideline-badge">8</span>
                    <div class="guideline-text">Parents must <strong>retain all payment receipts</strong> for verification purposes.</div>
                </div>
                <div class="guideline-item">
                    <span class="guideline-badge">9</span>
                    <div class="guideline-text">Official fee communications will be shared through school notices and registered contacts.</div>
                </div>
                <div class="guideline-item">
                    <span class="guideline-badge">10</span>
                    <div class="guideline-text">Any fee structure revisions will be communicated with <strong>prior notice</strong>.</div>
                </div>
            </div>

            <!-- Info Note -->
            <div class="info-note">
                <i class="bi bi-info-circle me-1"></i> For detailed fee information, please contact the school administration office.
            </div>

        </div>
    </div>
</section>

<?php include('footer.php') ?>
