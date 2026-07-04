<?php 
include('check_session.php');

include('db.php');



?>

<!DOCTYPE html>
<html lang="en">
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
      <h1>User Details</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item">User </li>
          <li class="breadcrumb-item active">Details</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
            <table class="table ">
    <tr>
        
        <th>User ID</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Email</th>
        <th>Country</th>
        <th>Phone</th>
        
        

    </tr>
    <?php 
    include ('db.php');
    $qery_p_d = "SELECT * FROM user";
    $sql = mysqli_query($connect, $qery_p_d);

    if (mysqli_num_rows($sql)) {
        while ($sql_a = mysqli_fetch_assoc($sql)) {
    ?>
    <tr>
    <td> <?php echo $sql_a['id'] ?></td>
        <td> <?php echo $sql_a['first_name'] ?></td>
        <td> <?php echo $sql_a['last_name']?></td>
        <td> <?php echo $sql_a['email'] ?></td>
        <td> <?php echo $sql_a['country'] ?></td>
        
        <td> <?php echo $sql_a['phone_no'] ?></td>
      
       						

    </tr>
    <?php 
        }
    } 
    ?> 
</table>

            </div>
          </div>

        </div>

       


        </div>
      </div>
    </section>

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <?php include('footer.php'); ?>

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

</html>