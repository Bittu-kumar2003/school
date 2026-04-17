<?php include('connection.php') ?>
<?php include('header.php') ?>
<?php include('menu2.php') ?>

<!-- Video Gallery Section -->
<div class="video-gallery-section py-5 bg-light">
    <div class="container">
        <!-- Section Header -->
        <div class="section-header text-center mb-5">
            <h2 class="section-title fw-medium py-1 px-4" style="font-family:Instrument Serif; border-radius: 10px; color: white; background-color: #9d0808; font-size: 52px; font-weight: 100">YouTube Video</h2>
            <p class="section-subtitle text-muted">Quality educational content for effective learning</p>
            <div class="divider mx-auto " style="width: 60px; height: 2px; background-color: #9d0808;"></div>

        </div>

        <!-- Video Grid -->
        <div class="row g-4">
            <?php
            $sql = "SELECT * FROM video_gallery ORDER BY category DESC LIMIT 6";
            $result = mysqli_query($conn, $sql);

            while ($row = mysqli_fetch_assoc($result)) {
                if (!empty($row['iframe_code'])) {
                    $iframe = $row['iframe_code'];

                    // Force iframe width 100% and height 200px
                    $iframe = preg_replace('/width="\d+"/', 'width="100%"', $iframe);
                    $iframe = preg_replace('/height="\d+"/', 'height="200"', $iframe);

                    // Add CSS class for styling
                    $iframe = preg_replace('/<iframe/', '<iframe class="video-embed rounded-top"', $iframe);

                    echo '<div class="col-lg-4 col-md-6 mb-4">';
                    echo '  <div class="video-card h-100 shadow-sm">';
                    echo '    <div class="video-embed-container">';
                    echo        $iframe;
                    echo '    </div>';
                    echo '    <div class="video-info p-3">';
                    echo '      <h5 class="video-title mb-0">' . htmlspecialchars($row['category']) . '</h5>';
                    echo '    </div>';
                    echo '  </div>';
                    echo '</div>';
                }
            }
            ?>

        </div>

        <!-- View More Button -->
        <div class="text-center mt-5">
            <a href="videoall.php" class="btn btn-outline-primary px-4 py-2">
                View All Videos <i class="bi bi-chevron-right ms-1"></i>
            </a>
        </div>
    </div>
</div>

<style>
    .video-gallery-section {
        background-color: #f8f9fa;
    }

    .section-title {
        font-size: 2rem;
        color: #9d0808;
    }

    .section-subtitle {
        font-size: 1rem;
        color: #6c757d;
    }

    .video-card {
        border-radius: 8px;
        transition: all 0.3s ease;
        background: white;
        overflow: hidden;
        border: 1px solid #e9ecef;
    }

    .video-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
        border-color: #9d0808;
    }

    .video-embed-container {
        position: relative;
        padding-bottom: 56.25%;
        /* 16:9 Aspect Ratio */
        height: 0;
        overflow: hidden;
    }

    .video-embed {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: 0;
    }

    .video-info {
        background: white;
    }

    .video-title {
        text-align: center;
        font-size: 1.1rem;
        color: #343a40;
        font-weight: 600;
    }

    .btn-outline-primary {
        border-color: #9d0808;
        color: #9d0808;
        border-width: 2px;
        font-weight: 500;
    }

    .btn-outline-primary:hover {
        background-color: #9d0808;
        color: white;
    }

    @media (max-width: 768px) {
        .section-title {
            font-size: 1.5rem;
        }
    }
</style>

<?php include('footer.php') ?>