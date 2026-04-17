<?php include('header.php') ?>
<?php include('connection.php') ?>
<!-- Navbar -->
<?php include('menu2.php') ?>

<!-- Carousel -->
<div id="mainCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">

  <!-- Indicators -->
  <div class="carousel-indicators">
    <?php
    $sql = "SELECT * FROM home_slider WHERE status = 1 ORDER BY id ASC";
    $result = mysqli_query($conn, $sql);
    $totalSlides = mysqli_num_rows($result);

    if ($totalSlides > 0) {
      for ($i = 0; $i < $totalSlides; $i++) {
        $activeClass = ($i == 0) ? 'active' : '';
        echo "<button type='button' data-bs-target='#mainCarousel' data-bs-slide-to='$i' class='$activeClass' aria-label='Slide " . ($i + 1) . "'></button>";
      }
    } else {
      for ($i = 0; $i < 3; $i++) {
        $activeClass = ($i == 0) ? 'active' : '';
        echo "<button type='button' data-bs-target='#mainCarousel' data-bs-slide-to='$i' class='$activeClass' aria-label='Slide " . ($i + 1) . "'></button>";
      }
    }
    ?>
  </div>

  <!-- Carousel Inner -->
  <div class="carousel-inner">
    <?php
    if ($totalSlides > 0) {
      mysqli_data_seek($result, 0);
      $i = 0;
      while ($row = mysqli_fetch_assoc($result)) {
        $activeClass = ($i == 0) ? 'active' : '';
        echo "
        <div class='carousel-item $activeClass'>
          <div class='image-blur-wrapper'>
            <img src='admin/{$row['image_path']}' class='d-block w-100' alt='Slide Image'>
          </div>
          <div class='carousel-caption d-flex flex-column justify-content-center align-items-center'>
            <div class='carousel-content'>
              <h5 class='carousel-title'>{$row['heading']}</h5>
              <p class='carousel-text'>{$row['subheading']}</p>
              <div class='mt-3 mt-md-4'>
                <a href='admissionenquiry.php' class='btn btn-carousel'>Apply Now</a>
              </div>
            </div>
          </div>
        </div>";
        $i++;
      }
    } else {
      $defaultSlides = [
        [
          "img" => "assets/image/about-img.png",
          "title" => "Empowering Girls, Shaping the Nation",
          "text" => "Holy Mission Girls' School is committed to nurturing confident, disciplined, and educated young women for a brighter future."
        ],
        [
          "img" => "assets/image/about-img.png",
          "title" => "Where Every Girl is a Leader",
          "text" => "Our students excel in academics, leadership, sports, and cultural activities with pride and purpose."
        ],
        [
          "img" => "assets/image/about-img.png",
          "title" => "Nurturing Future Leaders",
          "text" => "Our students consistently excel in academics, sports, and extracurricular activities."
        ]
      ];

      foreach ($defaultSlides as $index => $slide) {
        $activeClass = ($index == 0) ? 'active' : '';
        echo "
        <div class='carousel-item $activeClass'>
          <div class='image-blur-wrapper'>
            <img src='{$slide['img']}' class='d-block w-100' alt='Default Slide'>
          </div>
          <div class='carousel-caption d-flex flex-column justify-content-center align-items-center'>
            <div class='carousel-content'>
              <h5 class='carousel-title'>{$slide['title']}</h5>
              <p class='carousel-text'>{$slide['text']}</p>
              <div class='mt-3 mt-md-4'>
                <a href='admissionenquiry.php' class='btn btn-carousel'>Apply Now</a>
              </div>
            </div>
          </div>
        </div>";
      }
    }
    ?>
  </div>

  <!-- Controls -->
  <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>

</div>






<!-- About Section -->

<section id="about" class="about-section">
  <div class="container">
    <div class="row align-items-center">

      <!-- Image Column -->
      <div class="col-lg-6 mb-4 mb-lg-0">
        <div class="about-img-container position-relative rounded-4 overflow-hidden shadow">
          <img src="assets/image/about-img.png" alt="About Holy Mission Girls School" class="img-fluid w-100">
          <div class="img-overlay"></div>
        </div>
      </div>

      <!-- Content Column -->
      <div class="col-lg-6">
        <h2 class="section-title display-5 fw-bold mb-4 position-relative">
          <span class="position-relative z-index-1" style="color: #9d0808;">About <span class="text-dark">Our School</span></span>
          <span class="title-decoration position-absolute bottom-0 start-0"></span>
        </h2>

        <p class="lead fs-4 mb-4">
          Holy Mission Girls' School strives to create a caring and inclusive learning environment that helps every student grow with confidence, integrity, and compassion.
        </p>

        <div class="mb-4">
          <p>We believe in empowering young girls through a balanced approach to education — blending strong academics with values, discipline, and opportunities for all-round development. Our faculty and staff are committed to guiding each child to reach her fullest potential, both inside and outside the classroom.</p>
        </div>

        <ul class="feature-list list-unstyled mb-4">
          <li><i class="fas fa-check-circle" style="color: #9d0808;"></i> <strong>CBSE Affiliated</strong> with a student-focused curriculum</li>
          <li><i class="fas fa-check-circle" style="color: #9d0808;"></i> <strong>Qualified & Compassionate</strong> Teaching Faculty</li>
          <li><i class="fas fa-check-circle" style="color: #9d0808;"></i> <strong>Well-equipped Campus</strong> with modern learning facilities</li>
          <li><i class="fas fa-check-circle" style="color: #9d0808;"></i> <strong>Focus on Holistic Growth</strong> including arts, culture, and sports</li>
          <li><i class="fas fa-check-circle" style="color: #9d0808;"></i> <strong>Consistent Academic Excellence</strong> with full support for every learner</li>
        </ul>
        <div class="d-flex flex-wrap gap-3 mt-4">
          <a href="#" class="btn btn-learn" style="background-color: #9d0808; color: #fff;">

            Learn More <i class="fas fa-arrow-right ms-2"></i>
          </a>
        </div>
      </div>

    </div>
  </div>
</section>




<?php include('schoolmenu2.php') ?>
<!-- teacher sections here -->
<div id="teacherCarousel" class="carousel slide teacher-carousel" data-bs-ride="carousel" data-bs-interval="5000">
  <!-- Indicators -->
  <!-- <div class="custom-carousel-indicators">
    <button type="button" data-bs-target="#teacherCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#teacherCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#teacherCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div> -->

  <!-- Slides -->

  <?php
  $sql = "SELECT * FROM teachersection";
  $result = mysqli_query($conn, $sql);
  if (mysqli_num_rows($result) > 0) {
    $isFirst = true; // Flag to track first item
    while ($row = mysqli_fetch_assoc($result)) {
  ?>
      <div class="carousel-item <?php echo $isFirst ? 'active' : ''; ?>">
        <div class="container">
          <div class="teacher-card">
            <div class="teacher-image-container">
              <div class="teacher-image-frame">
                <img src="admin/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['team']); ?>">
              </div>
            </div>
            <div class="teacher-content">
              <h2><?php echo htmlspecialchars($row['team']); ?></h2>
              <div class="position"><?php echo htmlspecialchars($row['subject']); ?></div>
              <p><?php echo htmlspecialchars($row['message']); ?></p>
              <a href="#" class="read-more-btn">View Profile</a>
            </div>
          </div>
        </div>
      </div>
  <?php
      $isFirst = false; // All next items won't be active
    }
  } else {
    echo "<div class='carousel-item active'><div class='container'><p>No data found</p></div></div>";
  }
  ?>

  <!-- Controls -->
  <button class="custom-carousel-prev" type="button" data-bs-target="#teacherCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="custom-carousel-next" type="button" data-bs-target="#teacherCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>






<!-- News & Events Section -->
<div class="school-portal">
  <div class="heading">
    <h1>School <span style="color: var(--text-color);">News & Events</span> Portal</h1>
    <p>Stay updated with all the latest school activities, events, and academic schedules. Download event details and mark your calendars!</p>
  </div>

  <div class="content-section">
    <!-- Notice & Events Card -->
    <div class="card">
      <h2><i class="fas fa-calendar-alt"></i> Notice & Events</h2>
      <div class="scroll-container">
        <div class="scroll-content">
          <!-- Sample data - replace with PHP from your database -->
          <?php
          $sql = "SELECT * FROM events";
          $result = mysqli_query($conn, $sql);
          while ($row = mysqli_fetch_assoc($result)) {
            $event_id = $row['id'];

            // Fetch related PDF file
            $pdf_query = "SELECT file_path FROM event_files WHERE event_id = $event_id";
            $pdf_result = mysqli_query($conn, $pdf_query);
            $pdf_row = mysqli_fetch_assoc($pdf_result);
            $pdf_path = $pdf_row ? $pdf_row['file_path'] : '';
            echo "
            <div class='item-box'>
              <div class='item-details'>
                <h3>" . $row['event_name'] . "</h3>
                <p><i class='far fa-calendar-alt'></i> " . "Date:" . $row['event_date'] . "</p>
              </div>";
            if (!empty($pdf_path)) {
              echo "<a href='admin/" . $pdf_path . "' class='action-btn' target='_blank'>
                <i class='fas fa-file-pdf'></i> Details
              </a>";
            } else {
              echo "<button class='action-btn disabled' disabled>No PDF</button>";
            }
            echo "</div>";
          }
          ?>

        </div>
      </div>
    </div>

    <!-- Notice Card -->
    <div class="card">
      <h2><i class="fas fa-bullhorn"></i> Latest News</h2>
      <div class="scroll-container">
        <div class="scroll-content">
          <?php
          $sql = "SELECT * FROM lastesnews";
          $result = mysqli_query($conn, $sql);
          while ($row = mysqli_fetch_assoc($result)) {
            echo "
            <div class='item-box notice-item'>
            <div class='item-details'>
              <h3>" . $row['title'] . "</h3>
              <p><i class='far fa-calendar-alt'></i> " . "Date: " . $row['event_date'] . "</p>

            </div>
            <a href='{$row['link']}' class='action-btn'>
              <i class='fas fa-link'></i> View
            </a>
          </div>";
          }
          ?>
        </div>
      </div>
    </div>

    <!-- Important Links Card -->
    <!-- Important Links Card -->
    <div class="card">
      <h2><i class="fas fa-link"></i> Important Links</h2>
      <div class="scroll-container no-scroll">
        <div class="scroll-content">
          <a href="#" class="link-item">
            <i class="fas fa-calendar-alt"></i>
            <span>Academic Calendar</span>
            <i class="fas fa-chevron-right"></i>
          </a>
          <a href="#" class="link-item">
            <i class="fas fa-book"></i>
            <span>School Syllabus</span>
            <i class="fas fa-chevron-right"></i>
          </a>
          <a href="#" class="link-item">
            <i class="fas fa-user-graduate"></i>
            <span>Student Portal</span>
            <i class="fas fa-chevron-right"></i>
          </a>
          <a href="#" class="link-item">
            <i class="fas fa-chalkboard-teacher"></i>
            <span>Teacher Resources</span>
            <i class="fas fa-chevron-right"></i>
          </a>
          <a href="#" class="link-item">
            <i class="fas fa-bus"></i>
            <span>Transport Schedule</span>
            <i class="fas fa-chevron-right"></i>
          </a>
          <a href="#" class="link-item">
            <i class="fas fa-utensils"></i>
            <span>Lunch Menu</span>
            <i class="fas fa-chevron-right"></i>
          </a>
          <a href="#" class="link-item">
            <i class="fas fa-file-alt"></i>
            <span>School Policies</span>
            <i class="fas fa-chevron-right"></i>
          </a>
          <a href="#" class="link-item">
            <i class="fas fa-graduation-cap"></i>
            <span>Scholarships</span>
            <i class="fas fa-chevron-right"></i>
          </a>
        </div>
      </div>
    </div>

  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Function to initialize scrolling for a container
    function initScroll(container) {
      const content = container.querySelector('.scroll-content');
      const items = content.children;

      // Clone items to create infinite scroll effect
      Array.from(items).forEach(item => {
        const clone = item.cloneNode(true);
        content.appendChild(clone);
      });

      let scrollPos = 0;
      let isScrolling = true;
      let animationId;
      const scrollSpeed = 0.5; // Adjust speed (lower = slower)

      function scrollContent() {
        if (isScrolling) {
          scrollPos += scrollSpeed;

          // Reset to top when reaching bottom
          if (scrollPos >= content.scrollHeight / 2) {
            scrollPos = 0;
          }

          container.scrollTop = scrollPos;
        }
        animationId = requestAnimationFrame(scrollContent);
      }

      // Pause on hover
      container.addEventListener('mouseenter', () => {
        isScrolling = false;
      });

      container.addEventListener('mouseleave', () => {
        isScrolling = true;
      });

      // Start scrolling
      scrollContent();

      // Clean up
      container.addEventListener('unload', () => {
        cancelAnimationFrame(animationId);
      });
    }

    // Initialize scrolling for all scroll containers except no-scroll
    const scrollContainers = document.querySelectorAll('.scroll-container:not(.no-scroll)');
    scrollContainers.forEach(container => {
      initScroll(container);
    });
  });
</script>





<!-- sectionn Faclities  -->
<section class="facilities-section">
  <div class="container">
    <div class="section-title-container">
      <h2 class="section-title">Our School <span style="color: #212529;">Facilities</span></h2>
      <p class="section-subtitle">Designed to inspire learning, creativity, and growth in a safe and nurturing environment</p>
    </div>

    <div class="facility-grid">
      <!-- Library Section -->
      <div class="animate-facility">
        <div class="facility-card">
          <div class="facility-img-container">
            <img src="assets/image/library.jpg" alt="Modern School Library" class="facility-img">
            <span class="facility-badge">Learning Hub</span>
          </div>
          <div class="facility-content">
            <div class="facility-icon">📚</div>
            <h3 class="facility-title">Well-Stocked Library</h3>
            <p>
              Our state-of-the-art library provides a quiet and resource-rich environment that encourages reading, research, and learning. With a vast collection of academic, fiction, and reference books.
            </p>
            <ul class="facility-list">
              <li>2000+ books across various genres</li>
              <li>Comfortable reading corners with natural light</li>
              <li>Digital catalog system for easy access</li>
              <li>Regular book fairs and reading programs</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Laboratory Section -->
      <div class="animate-facility delay-1">
        <div class="facility-card">
          <div class="facility-img-container">
            <img src="assets/image/laboratory.jpg" alt="Science Laboratory" class="facility-img">
            <span class="facility-badge">Innovation Lab</span>
          </div>
          <div class="facility-content">
            <div class="facility-icon">🔬</div>
            <h3 class="facility-title">Modern Laboratories</h3>
            <p>
              Our Science and Computer labs are fully equipped with the latest tools and safety measures, enabling students to explore, experiment, and enhance their practical knowledge.
            </p>
            <ul class="facility-list">
              <li>Fully-equipped Physics, Chemistry, Biology Labs</li>
              <li>Computer Lab with high-speed internet</li>
              <li>Safety-first environment with supervisors</li>
              <li>Regular equipment upgrades</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Transport Section -->
      <div class="animate-facility delay-2">
        <div class="facility-card">
          <div class="facility-img-container">
            <img src="assets/image/bus.jpg" alt="School Transport" class="facility-img" style="object-fit: contain; background: #f5f5f5;">
            <span class="facility-badge">Safe Travel</span>
          </div>
          <div class="facility-content">
            <div class="facility-icon">🚌</div>
            <h3 class="facility-title">Safe School Transport</h3>
            <p>
              Our GPS-enabled school buses cover various routes across Hajipur and nearby areas. Each vehicle is operated by trained drivers and equipped with safety tools.
            </p>
            <ul class="facility-list">
              <li>Well-maintained buses with experienced drivers</li>
              <li>Strict adherence to safety protocols during travel</li>
              <li>Designated pick-up and drop-off points for convenience</li>
              <li>Regular vehicle servicing and safety checks</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Campus Section -->
      <div class="animate-facility delay-3">
        <div class="facility-card">
          <div class="facility-img-container">
            <img src="assets/image/school-campus.jpg" alt="School Campus" class="facility-img">
            <span class="facility-badge">Green Campus</span>
          </div>
          <div class="facility-content">
            <div class="facility-icon">🏫</div>
            <h3 class="facility-title">Clean & Green Campus</h3>
            <p>
              The campus of Oasis Residential Public School is clean, eco-friendly, and secure. With CCTV coverage, smart classrooms, gardens, and playgrounds.
            </p>
            <ul class="facility-list">
              <li>24/7 CCTV Surveillance across campus</li>
              <li>Separate play zones for different ages</li>
              <li>Beautiful green landscaping</li>
              <li>Eco-friendly initiatives</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>



<!-- sectionn parents testonomail -->
<section class="testimonial-section">
  <h2 class="section-title-title" style="text-align: center;font-size: 2.3rem;font-weight: 700;color:white;">What Parents Say</h2>

  <div class="testimonial-container">
    <button class="nav-button prev" aria-label="Previous testimonial">❮</button>
    <div class="scroll-wrapper">
      <div class="scroll-track">
        <?php
        $sql = "select * from parentsfeedback";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
            echo "
            <div class='testimonial-card'>
              <div class='parent-name'>" . $row['parent_name'] . "</div>
              <p class='parent-feedback'>" . $row['description'] . "</p>
            </div>
            ";
          }
        } else {
          echo "
          <div class='testimonial-card'>
            <div class='parent-name'>No Testimonial Found</div>
            <p class='parent-feedback'>No Testimonial Found</p>
          </div>
          ";
        }
        ?>
        <!-- <div class="testimonial-card">
          <div class="parent-name">Mr. Rajiv Mehta</div>
          <p class="parent-feedback">
            Teachers are supportive and curriculum is balanced. We're happy with our child's progress.
          </p>
        </div>

        <div class="testimonial-card">
          <div class="parent-name">Mrs. Sunita Verma</div>
          <p class="parent-feedback">
            Great communication with parents and safe atmosphere. Highly recommended!
          </p>
        </div>

        <div class="testimonial-card">
          <div class="parent-name">Mr. Amit Patel</div>
          <p class="parent-feedback">
            Excellent facilities and dedicated staff. My child has shown remarkable improvement.
          </p>
        </div> -->

      </div>
    </div>
    <button class="nav-button next" aria-label="Next testimonial">❯</button>
  </div>
</section>


<!-- sectionn  Image-->
<section class="campus-slider-section">
  <h2 class="section-title-title" style="text-align: center;font-size: 2.3rem;font-weight: 700;color: #9d0808;">Our Campus<span style="color: black;"> Moments</span></h2>
  <div class="campus-scroll-container">
    <div class="campus-scroll-track">

      <!-- Original Cards -->
      <?php
      $sql = "select * from media_gallery";
      $result = mysqli_query($conn, $sql);
      if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
          echo "
          <div class='campus-image-card' style='object-fit: contain; width:12%;'>
            <img src='admin/" . $row['image_path'] . "' alt='" . $row['category'] . "'>
          </div>
          ";
        }
      } else {
        echo "
        <div class='campus-image-card'>
          <img src='' alt='No image'>
        </div>
        ";
      }
      ?>
    </div>
  </div>
  </div>
</section>
<?php include('footer.php') ?>