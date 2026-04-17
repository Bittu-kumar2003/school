<?php include('header.php') ?>
<?php include('connection.php') ?>
<!-- Announcement Bar with Properly Spaced Latest News -->
<div class="announcement-bar" style="background-color: #9d0808;">
  <div class="announcement-container">
    <!-- Fixed Latest News with 30px margins -->
    <div class="latest-news">
      <span class="news-label">LATEST NEWS:</span>
    </div>
    <?php
    $query = "SELECT title, event_date, description FROM lastesnews ORDER BY event_date DESC";
    $result = mysqli_query($conn, $query);
    ?>
    <div class="announcement-scroll-wrapper">
      <div class="announcement-track">
        <?php while ($row = mysqli_fetch_assoc($result)) : ?>
          <div class="announcement-item">
            <i class="fas fa-bullhorn"></i>
            <span>
              <?php
              echo htmlspecialchars($row['title']);
              if (!empty($row['event_date'])) {
                echo " - " . date('M d, Y', strtotime($row['event_date']));
              }
              echo " | ";
              echo htmlspecialchars($row['description']);
              ?>
            </span>
          </div>
          <div class="announcement-separator">•</div>
        <?php endwhile; ?>
      </div>
    </div>
  </div>
</div>




<div class="logo-section">
  <div class="logo-container">
    <!-- Left Logo with Text -->
    <div class="logo-left-container">
      <img src="assets/image/schoolmenu/logo.jpg" alt="School Logo" class="logo-left">
      <div class="school-text">
        <h1 class="school-name" style="font-size:35px; font-weight: 900;">HOLY MISSION GIRL SCHOOL</h1>
        <p class="school-subheading" style="text-align: center;">Affiliated to CBSE | Estd. 2014</p>
      </div>
    </div>
    <!-- Right Logo -->
    <div class="logo-right-container">
      <img src="assets/image/schoolmenu/logo.jpg" alt="School Logo" class="logo-right">
    </div>
  </div>
</div>

<style>
  .logo-section {
    background-color: #f8f9fa;
    padding: 15px 0;
    border-bottom: 1px solid #e0e0e0;
  }

  .logo-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
  }

  .logo-left-container {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .logo-right-container {
    display: flex;
    align-items: center;
  }

  .logo-left,
  .logo-right {
    width: 90px;
    height: 90px;
    object-fit: contain;
    border-radius: 8px;
    /* box-shadow: 0 2px 5px rgba(0,0,0,0.1); */
  }

  .school-text {
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  .school-name {
    font-size: 1.8rem;
    color: #9d0808;
    margin: 0;
    font-weight: 600;
    line-height: 1.0;
  }

  .school-subheading {
    font-size: 1rem;
    color: #7f8c8d;
    margin: 5px 0 0;
    font-weight: 500;
  }

  @media (max-width: 768px) {
    .logo-container {
      flex-direction: column;
      gap: 15px;
    }

    .logo-left-container {
      flex-direction: column;
      text-align: center;
      gap: 10px;
    }

    .school-name {
      font-size: 1.5rem;
    }

    .logo-right {
      display: none;
    }
  }
</style>




<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top" style="background-color: #9d0808;">
  <div class="container">

    <!-- Mobile toggle button -->
    <button class="navbar-toggler navbar-toggler-custom ms-auto" type="button"
      data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false"
      aria-label="Toggle navigation">
      <i class="bi bi-list navbar-toggler-icon-custom"></i>
    </button>

    <!-- Nav items -->
    <div class="collapse navbar-collapse justify-content-lg-center" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item active">
          <a class="nav-link" href="index.php">
            <i class="bi bi-house-door d-lg-none me-2"></i>Home
          </a>
        </li>

        <!-- About Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button"
            data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-info-circle d-lg-none me-2"></i>About Us
          </a>
          <ul class="dropdown-menu animate__animated animate__fadeIn" style="background-color: #9d0808;">
            <li><a class="dropdown-item" href="chairman.php">

                <i class="bi bi-person-square me-2"></i>Chairman's Message
              </a></li>
            <li><a class="dropdown-item" href="director.php">

                <i class="bi bi-person-video2 me-2"></i>Director's Message
              </a></li>
            <li><a class="dropdown-item" href="principal.php">
                <i class="bi bi-person-badge me-2"></i>Principal's Message
              </a></li>
            <li><a class="dropdown-item" href="mission_vision.php">

                <i class="bi bi-eye me-2"></i>Vision & Mission
              </a></li>
            <!-- <li><a class="dropdown-item" href="team.php">
                  <i class="bi bi-people me-2"></i>Our Team
                </a></li> -->
          </ul>
        </li>

        <!-- Academics Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button"
            data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-book d-lg-none me-2"></i>Academics
          </a>
          <ul class="dropdown-menu animate__animated animate__fadeIn" style="background-color: #9d0808;">
            <li><a class="dropdown-item" href="idea.php">
                <i class="bi bi-lightbulb me-2"></i>Creative Approach
              </a></li>
            <li><a class="dropdown-item" href="scope.php">
                <i class="bi bi-journal-bookmark me-2"></i>Scope of Our Curriculum
              </a></li>
            <li><a class="dropdown-item" href="classroom.php">

                <i class="bi bi-building me-2"></i>Our School Environment
              </a></li>
            <!-- <li><a class="dropdown-item" href="#">
                  <i class="bi bi-puzzle me-2"></i>Classroom Strategy
                </a></li> -->
            <li><a class="dropdown-item" href="mandatory.php">

                <i class="bi bi-file-earmark-text me-2"></i>Mandatory Disclosure
              </a></li>
          </ul>
        </li>

        <!-- Admission Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button"
            data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-plus d-lg-none me-2"></i>Admission
          </a>
          <ul class="dropdown-menu animate__animated animate__fadeIn" style="background-color: #9d0808;">
            <li><a class="dropdown-item" href="feestructure.php">
                <i class="bi bi-cash-stack me-2"></i>Fee Structure
              </a></li>
            <li><a class="dropdown-item" href="admissioncriteria.php">

                <i class="bi bi-clipboard-check me-2"></i>Admission Criteria
              </a></li>
            <li><a class="dropdown-item" href="contact.php">

                <i class="bi bi-question-circle me-2"></i>Admission Enquiry
              </a></li>
          </ul>
        </li>

        <!-- Facility -->
        <li class="nav-item">
          <a class="nav-link" href="facility.php">

            <i class="bi bi-building d-lg-none me-2"></i>Facility
          </a>
        </li>

        <!-- Gallery Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button"
            data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-images d-lg-none me-2"></i>Gallery
          </a>
          <ul class="dropdown-menu animate__animated animate__fadeIn" style="background-color: #9d0808;">
            <li><a class="dropdown-item" href="image.php">
                <i class="bi bi-camera me-2"></i>Photos
              </a></li>
            <li><a class="dropdown-item" href="video.php">
                <i class="bi bi-camera-video me-2"></i>Videos
              </a></li>
          </ul>
        </li>

        <!-- Contact -->
        <li class="nav-item">
          <a class="nav-link" href="contact.php">
            <i class="bi bi-telephone d-lg-none me-2"></i>Contact Us
          </a>
        </li>

        <!-- Student Login -->
        <li class="nav-item">
          <a class="nav-link" href="studentlogin.php">

            <i class="bi bi-person-circle d-lg-none me-2"></i>Student Login
          </a>
        </li>
      </ul>
    </div>

    <!-- Additional items on the right (hidden on mobile) -->
    <div class="d-none d-lg-flex ms-auto">
      <a href="admissionenquiry.php" class="btn btn-outline-light btn-sm ms-2">
        <i class="bi bi-pencil-square"></i> Apply Admission
      </a>
    </div>

    <!-- mobile size -->
    <!-- Add this fixed mobile button at the bottom of your page (before closing body tag) -->
    <!-- Fixed Mobile Button (appears only on mobile) -->
    <div class="d-block d-lg-none fixed-bottom p-3" style="background-color: transparent;">
      <div class="container px-0">
        <a href="admissionenquiry.php" class="btn btn-danger btn-lg w-100 rounded-pill shadow-sm"
          style="font-weight: 500; letter-spacing: 0.5px;">
          <i class="bi bi-pencil-square me-2"></i> Apply Admission
        </a>
      </div>
    </div>
  </div>
</nav>
<!-- Add this CSS in your head section or CSS file -->
<style>
  /* Enable hover dropdowns for desktop only */
  @media (min-width: 992px) {
    .navbar .nav-item:hover .dropdown-menu {
      display: block;
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    .navbar .dropdown-menu {
      display: block;
      opacity: 0;
      visibility: hidden;
      transform: translateY(10px);
      transition: all 0.5s ease;
    }
  }

  /* Apply admission button */
  /* For mobile fixed button */
  @media (max-width: 991px) {
    body {
      padding-bottom: 80px;
      /* Increased padding for better spacing */
    }

    .fixed-bottom {
      z-index: 1030;
      padding: 10px 15px !important;
      left: 0;
      right: 0;
    }

    .fixed-bottom .btn {
      margin-bottom: 0;
      padding: 12px 20px;
      font-size: 1rem;
      border: none;
      box-shadow: 0 4px 12px rgba(157, 8, 8, 0.3);
      transition: all 0.3s ease;
      background: linear-gradient(135deg, #9d0808, #c50a0a);
    }

    .fixed-bottom .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(157, 8, 8, 0.4);
    }

    .fixed-bottom .btn:active {
      transform: translateY(0);
    }
  }

  /* Keep original navbar button on desktop */
  @media (min-width: 992px) {
    .fixed-bottom {
      display: none !important;
    }

    /* Enhance desktop button */
    .navbar .btn-outline-light {
      border-radius: 50px;
      padding: 6px 16px;
      transition: all 0.3s ease;
      border-width: 1.5px;
    }

    .navbar .btn-outline-light:hover {
      background-color: rgba(255, 255, 255, 0.1);
      transform: translateY(-1px);
    }
  }
</style>

<!-- Vertical Enquiry Button -->
<?php include('enquiry.php'); ?>


</body>

</html>