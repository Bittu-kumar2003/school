<?php include('header.php') ?>
<?php include('menu2.php') ?>
<style>
    :root {
        --primary-color: #9d0808;
        --primary-hover: #c20a0a;
        --secondary-color: #f8f9fa;
        --text-light: #ffffff;
        --text-dark: #212529;
    }
</style>
<section class="py-5" style="background-color: var(--secondary-color);">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold mb-3" style="color: var(--primary-color);">Our Team</h2>
      <div class="mx-auto" style="width: 80px; height: 4px; background: linear-gradient(90deg, var(--primary-color), var(--primary-hover));"></div>
    </div>

    <div class="row g-4">
      <!-- Team Member 1 -->
      <div class="col-md-4">
        <div class="bg-white text-center p-4 shadow-sm rounded h-100">
          <!--<img src="assets/image/team1.jpg" class="rounded-circle mb-3" alt="Chairman" width="100">-->
          <h5 class="fw-semibold mb-1" style="color: var(--primary-color);">Mr. Rajeev Kumar</h5>
          <p class="text-muted mb-2">Chairman</p>
          <p class="text-muted small">Guiding the vision and direction of the school with strong leadership and values.</p>
        </div>
      </div>

      <!-- Team Member 2 -->
      <div class="col-md-4">
        <div class="bg-white text-center p-4 shadow-sm rounded h-100">
          <!--<img src="assets/image/team2.jpg" class="rounded-circle mb-3" alt="Director" width="100">-->
          <h5 class="fw-semibold mb-1" style="color: var(--primary-color);">Mrs. Nidhi Kumari</h5>
          <p class="text-muted mb-2">Director</p>
          <p class="text-muted small">Focused on academic excellence and school management with dedication and care.</p>
        </div>
      </div>

      <!-- Team Member 3 -->
      <div class="col-md-4">
        <div class="bg-white text-center p-4 shadow-sm rounded h-100">
          <!--<img src="assets/image/team3.jpg" class="rounded-circle mb-3" alt="Principal" width="100">-->
          <h5 class="fw-semibold mb-1" style="color: var(--primary-color);">Mrs. Sunita Sinha</h5>
          <p class="text-muted mb-2">Principal</p>
          <p class="text-muted small">Leads with a passion for education, discipline, and student development.</p>
        </div>
      </div>
    </div>
  </div>
</section>






<?php include('footer.php') ?>