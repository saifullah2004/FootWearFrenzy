<?php 
include('check_session.php');
include('db.php');


?>

<!DOCTYPE html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Footwear Frenzy</title>
  <link rel="icon" href="upload-images/fevicon.png" type="image/gif" />
  
</head>
<php lang="en">
<?php
  include('head.php');
   ?>

<body>
<?php
  include('header.php');
   ?>
  <?php
  include('sidebar.php');
   ?>

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Dashboard</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section dashboard">
      <div class="row">

        <!-- Left side columns -->
        <div class="col-lg-8">
          <div class="row">

            <!-- Sales Card -->
            <div class="col-xxl-4 col-md-6">
              <div class="card info-card sales-card">

                

                <div class="card-body">
                  <?php 
                  
                  $q_n_o="SELECT * FROM orders ";
                  $result_n_o=mysqli_query($connect,$q_n_o);
                  $row_n_o=mysqli_num_rows($result_n_o);
                  
                  
                  ?>
                  <h5 class="card-title">Total <span>| Order</span></h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-cart"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo $row_n_o; ?></h6>

                    </div>
                  </div>
                </div>

              </div>
            </div><!-- End Sales Card -->

            <!-- Revenue Card -->
            
            <!-- Customers Card -->
            <div class="col-xxl-4 col-xl-12">

              <div class="card info-card customers-card">
              <?php 
                  
                  $q_u_o="SELECT * FROM user ";
                  $result_u_o=mysqli_query($connect,$q_u_o);
                  $row_u_o=mysqli_num_rows($result_u_o);
                  
                  
                  ?>
               

                <div class="card-body">
                  <h5 class="card-title">Total <span>| User</span></h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> 
                      <i class="bi bi-people"></i>
                    </div>
                    
                    <div class="ps-3">
                      <h6><?php echo $row_u_o; ?></h6>

                    </div>
                  </div>

                </div>
              </div>

            </div><!-- End Customers Card -->

            <!-- Reports -->
            
            <!-- Recent Sales -->
            <!-- End Recent Sales -->

            <!-- Top Selling -->
            
          </div>
        </div><!-- End Left side columns -->

        <!-- Right side columns -->
        <div class="col-lg-4">

          <!-- Recent Activity -->
          
          <!-- Budget Report -->
          
          <!-- Website Traffic -->
          
          <!-- News & Updates Traffic -->
          <!-- End News & Updates -->

        </div><!-- End Right side columns -->

      </div>
    </section>

  </main><!-- End #main -->
<?php include('footer.php') ?>
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/chart.js/chart.umd.js"></script>
  <script src="assets/vendor/echarts/echarts.min.js"></script>
  <script src="assets/vendor/quill/quill.min.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</php>