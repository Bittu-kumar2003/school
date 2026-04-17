<?php include('header.php') ?>
<?php include('connection.php') ?>
<!-- Navbar -->
<?php include('menu2.php') ?>
<section class="py-5" style="background-color: #f8f9fa;">
  <div class="container">
    <h2 class="mb-4 text-center">Admission Criteria</h2>

    <!-- Nursery to UKG -->
    <div class="card mb-4 shadow-sm">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Nursery, LKG & UKG</h5>
      </div>
      <div class="card-body">
        <ul class="mb-0">
          <li><strong>Age Criteria:</strong> Minimum 3 years (Nursery), 4 years (LKG), 5 years (UKG) as on 31st March of the academic year.</li>
          <li><strong>Documents Required:</strong> Birth certificate, passport-size photographs, and address proof.</li>
          <li><strong>Interaction:</strong> Informal interaction with the child and parents.</li>
        </ul>
      </div>
    </div>

    <!-- Class 1 to 7 -->
    <div class="card mb-4 shadow-sm">
      <div class="card-header bg-success text-white">
        <h5 class="mb-0">Classes 1 to 7</h5>
      </div>
      <div class="card-body">
        <ul class="mb-0">
          <li><strong>Eligibility:</strong> Successful completion of the previous class from a recognized school.</li>
          <li><strong>Age Criteria:</strong> Minimum 6 years for Class 1, and so on (as per class level).</li>
          <li><strong>Documents Required:</strong> Transfer Certificate (TC), Report Card, Birth Certificate, Passport-size Photographs, Address Proof.</li>
          <li><strong>Assessment:</strong> Basic written test in English, Mathematics, and Environmental Science followed by an interaction session.</li>
        </ul>
      </div>
    </div>

    <!-- Class 8 to 10 -->
    <div class="card mb-4 shadow-sm">
      <div class="card-header bg-danger text-white">
        <h5 class="mb-0">Classes 8 to 10</h5>
      </div>
      <div class="card-body">
        <ul class="mb-0">
          <li><strong>Eligibility:</strong> Student must have a strong academic background with a valid Transfer Certificate from a recognized institution.</li>
          <li><strong>Documents Required:</strong> Transfer Certificate, Previous Year Report Card, Birth Certificate, Passport-size Photos, Address and ID Proof.</li>
          <li><strong>Admission Test:</strong> Written entrance test in core subjects (English, Mathematics, Science).</li>
          <li><strong>Interview:</strong> Personal interaction with student and guardian to assess readiness for academic curriculum.</li>
        </ul>
      </div>
    </div>
  </div>
</section>
<?php include('footer.php') ?>