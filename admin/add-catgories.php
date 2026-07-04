<?php
include('check_session.php');

include('db.php');
if (isset($_POST['add'])) {
    $c_name = $_POST['name'];
    $product = $_POST['product'];

    $c_pic_name = $_FILES['c_pic']['name'];
    $c_pic_tmp = $_FILES['c_pic']['tmp_name'];
    $destination_path = "upload-images/catagories/parent_category/" . $c_pic_name;

    if (move_uploaded_file($c_pic_tmp, $destination_path)) {
        $query = "INSERT INTO category(c_name, c_pic, P_stock) VALUES ('$c_name', '$c_pic_name', '$product')";
        
        if (mysqli_query($connect, $query)) {
            ?>
            <script>
                alert('Data Save Successfully!');
                window.location.href = '';
            </script>
            <?php
        } else {
            ?>
            <script>
                alert('Data Save Not Successfully!');
            </script>
            <?php
        }
    } else {
        echo "Error moving uploaded file to destination path.";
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
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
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
              <form class="row g-3" method="POST" enctype="multipart/form-data">
                <div class="col-md-12">
                  <label for="validationDefault01" class="form-label">Catagory name</label>
                  <input type="text" name="name" class="form-control" id="validationDefault01" value="" required>
                </div>
                
              
                <div class="col-md-12">
                  <label for="validationDefault01" class="form-label">Picture </label>
                  <input type="file" name="c_pic" class="form-control" id="validationDefault01" value="" required>
                </div>

                <div class="col-md-12">
                  <label for="validationDefault01" class="form-label">Product Stock </label>
                  <input type="text" name="product" class="form-control" id="validationDefault01" value="" required>
                </div>

               
                <div class="col-12">
                  <button class="btn btn-primary" name="add" type="submit">Add Catagories</button>
                </div>
    

                <div class="col-12">
                  <button class="btn btn-primary" name="add" type="submit">Add Cata</button>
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