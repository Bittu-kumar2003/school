<?php include('header.php'); ?>
<?php include('connection.php'); ?>
<?php include('menu2.php'); ?>

<style>
    .gallery-section {
        padding: 60px 0;
        background-color: #f8f9fa;
        font-family: 'Poppins', sans-serif;
    }

    .section-title {
        position: relative;
        margin-bottom: 50px;
        text-align: center;
    }

    .section-title h2 {
        display: inline-block;
        font-size: 2.5rem;
        font-weight: 700;
        color: #9d0808;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 20px;
        padding-bottom: 15px;
    }

    .section-title h2:after {
        content: '';
        position: absolute;
        display: block;
        width: 80px;
        height: 3px;
        background: linear-gradient(90deg, #9d0808, #d62727);
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
    }

    .gallery-filter {
        text-align: center;
        margin-bottom: 40px;
    }

    .filter-btn {
        display: inline-block;
        padding: 8px 20px;
        background: #fff;
        border: 1px solid #ddd;
        color: #555;
        margin: 0 5px 10px;
        border-radius: 30px;
        font-weight: 500;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 0.5px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .filter-btn:hover,
    .filter-btn.active {
        background: #9d0808;
        color: #fff;
        border-color: #9d0808;
    }

    .gallery-item {
        margin-bottom: 30px;
        overflow: hidden;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.4s ease;
    }

    .gallery-item:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }

    .gallery-img-container {
        position: relative;
        overflow: hidden;
    }

    .gallery-img {
        width: 100%;
        height: 250px;
        object-fit: scale-down;
        transition: transform 0.5s ease;
    }

    .gallery-item:hover .gallery-img {
        transform: scale(1.1);
    }

    .gallery-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(157, 8, 8, 0.8);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .gallery-item:hover .gallery-overlay {
        opacity: 1;
    }

    .view-btn {
        color: #fff;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 10px 20px;
        border: 2px solid #fff;
        border-radius: 30px;
        transition: all 0.3s ease;
    }

    .view-btn:hover {
        background: #fff;
        color: #9d0808;
        text-decoration: none;
    }

    .gallery-caption {
        padding: 15px;
        background: #9d0808;
        text-align: center;
        border-radius: 14px;
    }

    .gallery-caption h4 {
        font-size: 16px;
        font-weight: 600;
        color: white;
        margin-bottom: 5px;
        text-transform: uppercase;
    }

    .gallery-caption p {
        font-size: 13px;
        color: #777;
        margin-bottom: 0;
    }

    /* Lightbox styling */
    .mfp-image-holder .mfp-close, 
    .mfp-iframe-holder .mfp-close {
        color: #fff;
        right: 10px;
        text-align: right;
        padding-right: 10px;
        font-size: 40px;
    }

    .mfp-title {
        text-align: center;
        padding: 10px;
        color: #fff;
        background: rgba(0, 0, 0, 0.7);
    }

    /* Responsive adjustments */
    @media (max-width: 992px) {
        .section-title h2 {
            font-size: 2rem;
        }
    }

    @media (max-width: 768px) {
        .section-title h2 {
            font-size: 1.8rem;
        }
        
        .gallery-img {
            height: 200px;
        }
    }

    @media (max-width: 576px) {
        .section-title h2 {
            font-size: 1.5rem;
        }
        
        .filter-btn {
            padding: 6px 15px;
            font-size: 11px;
            margin: 0 3px 8px;
        }
    }
</style>
<div class="gallery-section">
    <div class="container">
        <div class="section-title">
            <h2>Our Image <span style="color: #333;">Gallery</span>  </h2>
        </div>

        <!-- Gallery Filter -->
        <div class="gallery-filter">
            <button class="filter-btn active" data-filter="*">All</button>
            <?php
            $categories = $conn->query("SELECT DISTINCT category FROM media_gallery");
            while($cat = $categories->fetch_assoc()):
            ?>
            <button class="filter-btn" data-filter=".<?php echo str_replace(' ', '-', strtolower($cat['category'])); ?>">
                <?php echo htmlspecialchars($cat['category']); ?>
            </button>
            <?php endwhile; ?>
        </div>

        <!-- Gallery Grid -->
        <div class="row gallery-grid">
            <?php
            $sql = "SELECT * FROM media_gallery";
            $result = $conn->query($sql);
            while($row = $result->fetch_assoc()):
                $filter_class = str_replace(' ', '-', strtolower($row['category']));
            ?>
            <div class="col-lg-4 col-md-6 gallery-item <?php echo $filter_class; ?>">
                <div class="gallery-img-container">
                    <img src="<?php echo 'admin/' . $row['image_path']; ?>" class="gallery-img" alt="<?php echo htmlspecialchars($row['category']); ?>">
                    <div class="gallery-overlay">
                        <a href="<?php echo 'admin/' . $row['image_path']; ?>" class="view-btn image-popup">View Full</a>
                    </div>
                </div>
                <div class="gallery-caption">
                    <h4><?php echo htmlspecialchars($row['category']); ?></h4>
                   
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>

<!-- Add required JS libraries -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.isotope/3.0.6/isotope.pkgd.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialize Isotope
        var $grid = $('.gallery-grid').isotope({
            itemSelector: '.gallery-item',
            layoutMode: 'fitRows'
        });

        // Filter items on button click
        $('.gallery-filter').on('click', 'button', function() {
            var filterValue = $(this).attr('data-filter');
            $grid.isotope({ filter: filterValue });
            
            // Update active class
            $('.filter-btn').removeClass('active');
            $(this).addClass('active');
        });

        // Initialize Magnific Popup
        $('.image-popup').magnificPopup({
            type: 'image',
            gallery: {
                enabled: true
            },
            image: {
                titleSrc: function(item) {
                    return item.el.parent().siblings('.gallery-caption').find('h4').text();
                }
            }
        });
    });
</script>