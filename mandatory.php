<?php include('header.php') ?>
<?php include('menu2.php') ?>
<style>
    :root {
        --primary-color: #9d0808;
        --primary-hover: #c20a0a;
        --secondary-color: #f8f9fa;
        --text-light: #ffffff;
        --text-dark: #212529;
        --section-padding: 4rem 0;
        --border-radius: 8px;
        --box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    /* Base Styles */
    body {
        font-family: 'Poppins', sans-serif;
        line-height: 1.6;
        color: var(--text-dark);
    }

    h2, h3, h4, h5 {
        font-weight: 700;
        margin-bottom: 1.5rem;
    }

    a {
        color: var(--primary-color);
        text-decoration: none;
        transition: all 0.3s ease;
    }

    a:hover {
        color: var(--primary-hover);
        text-decoration: underline;
    }

    /* Header Section */
    .disclosure-header {
        text-align: center;
        margin-bottom: 3rem;
        position: relative;
    }

    .disclosure-header h2 {
        font-size: 2.5rem;
        color: var(--primary-color);
        position: relative;
        display: inline-block;
        padding-bottom: 1rem;
    }

    .disclosure-header h2::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), var(--primary-hover));
        border-radius: 2px;
    }

    /* Section Styles */
    .disclosure-section {
        margin-bottom: 3rem;
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 2rem;
        transition: transform 0.3s ease;
    }

    .disclosure-section:hover {
        transform: translateY(-5px);
    }

    .section-title {
        color: var(--primary-color);
        font-size: 1.5rem;
        border-bottom: 2px solid var(--primary-color);
        padding-bottom: 0.5rem;
        margin-bottom: 1.5rem;
        display: inline-block;
    }

    /* Table Styles */
    .disclosure-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 1.5rem;
    }

    .disclosure-table th, 
    .disclosure-table td {
        padding: 1rem;
        border: 1px solid #dee2e6;
        vertical-align: top;
    }

    .disclosure-table th {
        background-color: var(--primary-color);
        color: white;
        font-weight: 600;
    }

    .disclosure-table tr:nth-child(even) {
        background-color: rgba(157, 8, 8, 0.05);
    }

    .disclosure-table tr:hover {
        background-color: rgba(157, 8, 8, 0.1);
    }

    /* List Styles */
    .document-list {
        list-style-type: none;
        padding-left: 0;
    }

    .document-list li {
        padding: 1rem;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .document-list li:last-child {
        border-bottom: none;
    }

    .document-list li:hover {
        background-color: rgba(157, 8, 8, 0.05);
    }

    .download-btn {
        background-color: var(--primary-color);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 4px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .download-btn:hover {
        background-color: var(--primary-hover);
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* Result Section */
    .result-section {
        margin-top: 2rem;
    }

    .result-title {
        font-size: 1.25rem;
        color: var(--primary-color);
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px dashed var(--primary-color);
    }

    /* Responsive Adjustments */
    @media (max-width: 992px) {
        .disclosure-header h2 {
            font-size: 2rem;
        }
        
        .section-title {
            font-size: 1.3rem;
        }
    }

    @media (max-width: 768px) {
        .disclosure-section {
            padding: 1.5rem;
        }
        
        .disclosure-table th, 
        .disclosure-table td {
            padding: 0.75rem;
            font-size: 0.9rem;
        }
        
        .document-list li {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .download-btn {
            margin-top: 0.5rem;
            align-self: flex-end;
        }
    }

    @media (max-width: 576px) {
        .disclosure-header h2 {
            font-size: 1.75rem;
        }
        
        .section-title {
            font-size: 1.2rem;
        }
        
        .disclosure-table {
            display: block;
            overflow-x: auto;
            white-space: nowrap;
        }
    }
</style>

<section class="py-5" style="background-color: var(--secondary-color);">
  <div class="container">
    <div class="disclosure-header">
      <h2 class="fw-bold">Mandatory <span style="color: #212529;">Disclosure</span></h2>
      <p class="lead">Complete transparency about our institution's credentials and performance</p>
    </div>

    <!-- A. GENERAL INFORMATION -->
    <div class="disclosure-section">
      <h3 class="section-title">A. General Information</h3>
      <div class="table-responsive">
        <table class="disclosure-table">
          <tbody>
            <tr><th>1</th><td>NAME OF SCHOOL</td><td>HOLY MISSION GIRLS SCHOOL</td></tr>
            <tr><th>2</th><td>AFFILIATION NO (IF APPLICABLE)</td><td>_______</td></tr>
            <tr><th>3</th><td>SCHOOL CODE (IF APPLICABLE)</td><td>_______</td></tr>
            <tr><th>4</th><td>ADDRESS</td><td>Scantt road, Khagual, Patna, Bihar– 801105</td></tr>
            <tr><th>5</th><td>PRINCIPAL NAME & QUALIFICATION</td><td>_______</td></tr>
            <tr><th>6</th><td>SCHOOL EMAIL ID</td><td>_______</td></tr>
            <tr><th>7</th><td>CONTACT NUMBER</td><td>+91-9470601112</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- B. DOCUMENT AND INFORMATION -->
    <div class="disclosure-section">
      <h3 class="section-title">B. Documents and Information</h3>
      <ul class="document-list">
        <li>1. Affiliation Letter <a href="#" class="download-btn">Download File</a></li>
        <li>2. Registration Certificate <a href="#" class="download-btn">Download File</a></li>
        <li>3. NOC from State Govt <a href="#" class="download-btn">Download File</a></li>
        <li>4. Recognition Certificate <a href="#" class="download-btn">Download File</a></li>
        <li>5. Building Safety Certificate <a href="#" class="download-btn">Download File</a></li>
        <li>6. Fire Safety Certificate <a href="#" class="download-btn">Download File</a></li>
        <li>7. Water, Health & Sanitation Certificate <a href="#" class="download-btn">Download File</a></li>
        <li>8. Self Certificate <a href="#" class="download-btn">Download File</a></li>
      </ul>
    </div>

    <!-- C. RESULT AND ACADEMICS -->
    <div class="disclosure-section">
      <h3 class="section-title">C. Result and Academics</h3>
      <ul class="document-list">
        <li>1. Fee Structure <a href="#" class="download-btn">Download File</a></li>
        <li>2. Annual Academic Calendar <a href="#" class="download-btn">Download File</a></li>
        <li>3. School Managing Committee <a href="#" class="download-btn">Download File</a></li>
        <li>4. Parents Teachers Association (PTA) <a href="#" class="download-btn">Download File</a></li>
        <li>5. Last 3 Years' Board Results <a href="#" class="download-btn">Download File</a></li>
      </ul>

      <!-- Class X Result -->
      <div class="result-section">
        <h4 class="result-title">Result – Class X</h4>
        <div class="table-responsive">
          <table class="disclosure-table">
            <thead>
              <tr><th>Year</th><th>Registered</th><th>Passed</th><th>Pass %</th></tr>
            </thead>
            <tbody>
             <?php
             $sql="SELECT * FROM result_x";
             $result=mysqli_query($conn,$sql);
             if(mysqli_num_rows($result)>0){
               while($row=mysqli_fetch_assoc($result)){
                 echo "<tr>";
                 echo "<td>".$row['year']."</td>";
                 echo "<td>".$row['registered']."</td>";
                 echo "<td>".$row['passed']."</td>";
                 echo "<td>".$row['passpercentage']."</td>";
                 echo "</tr>";
               }
             }else{
               echo "0 result";
             }
             mysqli_close($conn);
             ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Class XII Result -->
      <!-- <div class="result-section">
        <h4 class="result-title">Result – Class XII</h4>
        <div class="table-responsive">
          <table class="disclosure-table">
            <thead>
              <tr><th>Year</th><th>Registered</th><th>Passed</th><th>Pass %</th></tr>
            </thead>
            <tbody>
              <tr><td>2022–23</td><td>25</td><td>21</td><td>84%</td></tr>
              <tr><td>2023–24</td><td>62</td><td>47</td><td>75.81%</td></tr>
              <tr><td>2024–25</td><td>52</td><td>40</td><td>76.92%</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div> -->

    <!-- D. STAFFING DETAILS -->
    <!-- <div class="disclosure-section">
      <h3 class="section-title">D. Staff Details</h3>
      <ul class="document-list">
        <li>Principal: MR. LALJI MAUTRYA</li>
        <li>Total Teachers: 51 (PGT: 14, TGT: 23, PRT: 10)</li>
        <li>Teacher–Student Ratio: 1.5:1</li>
        <li>Special Educator: SANGEETA CHAURASIA</li>
        <li>Counselor and Wellness Teacher: KAVITA SRIVASTAVA</li>
      </ul>
    </div> -->

    <!-- E. SCHOOL INFRASTRUCTURE -->
    <div class="disclosure-section">
      <h3 class="section-title">E. Infrastructure Details</h3>
      <ul class="document-list">
        <li>Campus Area: _________</li>
        <li>Classrooms: __________</li>
        <li>Laboratories (incl. Computer Labs): __________</li>
        <li>Internet Facility: Yes</li>
        <li>Girls' Toilets: 8</li>
        
        <li>School Infrastructure Video: <a href="#" target="_blank" class="download-btn">Watch Now</a></li>
      </ul>
    </div>
  </div>
</section>
<?php include('footer.php') ?>