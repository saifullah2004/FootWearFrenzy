<?php 
include('check_session.php');

include('db.php');

$getid= $_GET['myid'];
$s="SELECT * FROM limited_offer WHERE id='$getid'";
$h=mysqli_query($connect,$s);
$row=mysqli_fetch_assoc($h);




if (isset($_POST['save'])) {

  $p_name = $_POST['p_name'];
  $p_price = $_POST['p_price'];
  $p_discount_price = $_POST['p_discount_price'];
  $p_detail = $_POST['p_detail'];
  $persent_off = $_POST['persent_off'];
  

  // Check if 'p_stock' is set in $_POST
  $p_stock = $_POST['p_stock'];


$query="UPDATE limited_offer SET p_name='$p_name',p_price='$p_price',p_discount_price='$p_discount_price',p_detail='$p_detail',p_stock='$p_stock',persent_off='$persent_off' WHERE id='$getid'";

 if ($sql_a=mysqli_query($connect,$query)){
  ?>
  <script>
    window.location.href='';
    alert('Data Update Sucessfully !');
  </script><?php
 }

 else {
  ?>
  <script>
    alert('Data Updated Not Sucessfully !');
  </script><?php
 }

 

}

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
      <h1>Update Product</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item">Update</li>
          <li class="breadcrumb-item active">Product</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
             
              <!-- Browser Default Validation -->
              <form class="row g-3" method="POST"  enctype="multipart/form-data">
                <div class="col-md-12">
                  <label for="validationDefault01" class="form-label">Product name</label>
                  <input type="text" value="<?php echo $row['p_name']; ?>" name="p_name" class="form-control" id="validationDefault01" value="" required>
                </div>
                <div class="col-md-12">
                  <label for="validationDefault02" class="form-label">Product Price</label>
                  <input type="text" value="<?php echo $row['p_price']; ?>" name="p_price" class="form-control" id="validationDefault02" value="" required>
                </div>
                <div class="col-md-12">
                  <label for="validationDefaultUsername" class="form-label">Discount Price</label>
                  <div class="input-group">
        
                    <input type="text" class="form-control" value="<?php echo $row['p_discount_price']; ?>" name="p_discount_price" id="validationDefaultUsername" aria-describedby="inputGroupPrepend2" required>
                  </div>
                </div>




                <div class="col-md-12">
                  <label for="validationDefaultUsername" class="form-label">Product Stock</label>
                  <div class="input-group">
        
                    <input value="<?php echo $row['p_stock']; ?>" type="text" class="form-control" name="p_stock" id="validationDefaultUsername" aria-describedby="inputGroupPrepend2" required>
                  </div>
                </div>


                <div class="col-md-12">
                  <label for="validationDefaultUsername" class="form-label">Persent Off</label>
                  <div class="input-group">
        
                    <input value="<?php echo $row['persent_off']; ?>" type="text" class="form-control" name="persent_off" id="validationDefaultUsername" aria-describedby="inputGroupPrepend2" required>
                  </div>
                </div>




                
                <div class="col-md-12">
                  <label for="validationDefault03" class="form-label">Product Detail</label>
                  <input type="text" value="<?php echo $row['p_detail']; ?>"  class="form-control" name="p_detail" id="validationDefault03" required>
                </div>

               


                


                
          
                
               
               
                <div class="col-12">
                  <button class="btn btn-primary" name="save"id="btn" type="submit">Submit form</button>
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
  <?php
  include('footer.php');
   ?>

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