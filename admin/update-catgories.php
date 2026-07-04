<?php
include('check_session.php');

include('db.php');

$id = $_GET['id'];
$v = "SELECT * FROM category WHERE id='$id'";
$q = mysqli_query($connect, $v);
$f = mysqli_fetch_assoc($q);

if (isset($_POST['update'])) {
    $name = $_POST['c_name'];
    $product = $_POST['product'];

    $query = "UPDATE category SET c_name='$name', P_stock='$product' WHERE id='$id'";

    if (mysqli_query($connect, $query)) {
        ?>
        <script>
            alert('Data Update Successfully!');
        </script>
    <?php
    } else {
    ?>
        <script>
            alert('Data Updated Not Successfully!');
        </script>
<?php
    }
}
?>





<!DOCTYPE html>
<html lang="en">
<?php
  include('head.php');
   ?>
<body>

  <?php include('header.php') ?>
  <?php
  include('sidebar.php');
   ?>

  <main id="main" class="main">
 
    <div class="pagetitle">
      <h1>Form Validation</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item">Forms</li>
          <li class="breadcrumb-item active">Validation</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
             
              <!-- Browser Default Validation -->
              <form class="row g-3" method="POST">
                <div class="col-md-12">
                  <label for="validationDefault01" class="form-label">Catagory name</label>
                  <input type="text" name="c_name" value="<?php echo $f['c_name']; ?>" class="form-control" id="validationDefault01"  required>
                </div>

                <div class="col-md-12">
                  <label for="validationDefault01" class="form-label">Products</label>
                  <input type="text" name="product" value="<?php echo $f['P_stock']; ?>" class="form-control" id="validationDefault01"  required>
                </div>
                
               
                <div class="col-12">
                  <button class="btn btn-primary" name="update" type="submit">Update Catagories</button>
                </div>
              </form>
              <!-- End Browser Default Validation -->

            </div>
          </div>

        </div>

       


        </div>
      </div>
    </section>

  </main><!-- End #main -->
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