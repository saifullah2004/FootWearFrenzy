<?php
include('check_session.php');

include('db.php');

if (isset($_POST['save'])) {
    $p_name = $_POST['p_name'];
    $p_price = $_POST['p_price'];
    $p_discount_prize = $_POST['p_discount_prize'];
    $p_detail = $_POST['p_detail'];
    $p_cat = $_POST['p_cat'];
    $persent_off = $_POST['persent_off'];
    

    // Check if 'p_stock' is set in $_POST
    $p_stock = isset($_POST['p_stock']) ? $_POST['p_stock'] : '';

    // File handling corrections
    $p_pic = $_FILES['p_pic']['name'];
    $p_pic_tmp = $_FILES['p_pic']['tmp_name'];
    $destination_path = "upload-images/limited-offer/" . $p_pic;

    // Move uploaded file to destination
    if (move_uploaded_file($p_pic_tmp, $destination_path)) {
        $query = "INSERT INTO limited_offer(p_name, p_price, p_discount_price, p_detail,persent_off, p_pic, p_stock, p_cat) 
        VALUES ('$p_name','$p_price','$p_discount_prize','$p_detail','$persent_off','$p_pic','$p_stock','$p_cat')";

        if (mysqli_query($connect, $query)) {
            ?>
            <script>
                alert('Data Save Successfully!');
                //window.location.href='';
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
        ?>
        <script>
            alert('File Upload Failed!');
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

  
<?php
  include('header.php');
   ?>
  <?php
  include('sidebar.php');
   ?>

  <main id="main" class="main">
 
    <div class="pagetitle">
      <h1>Limited Offer</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item">Limited</li>
          <li class="breadcrumb-item active">Offer</li>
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
                  <input type="text" name="p_name" class="form-control" id="validationDefault01" value="" required>
                </div>
                <div class="col-md-12">
                  <label for="validationDefault02" class="form-label">Product Price</label>
                  <input type="text" name="p_price" class="form-control" id="validationDefault02" value="" required>
                </div>
                <div class="col-md-12">
                  <label for="validationDefaultUsername" class="form-label">Discount Prize</label>
                  <div class="input-group">
        
                    <input type="text" class="form-control" name="p_discount_prize" id="validationDefaultUsername" aria-describedby="inputGroupPrepend2" required>
                  </div>
                </div>




                <div class="col-md-12">
                  <label for="validationDefaultUsername" class="form-label">Product Stock</label>
                  <div class="input-group">
        
                    <input type="text" class="form-control" name="p_stock" id="validationDefaultUsername" aria-describedby="inputGroupPrepend2" required>
                  </div>
                </div>




                <div class="col-md-12">
                  <label for="validationDefault05" class="form-label">Product Image</label>
                  <input  required type="file" name="p_pic" class="form-control" id="validationDefault05" >
                </div>

                <div class="col-md-12">
                  <label for="validationDefault05" class="form-label">Persent OFF</label>
                  <input type="text" class="form-control" name="persent_off" id="validationDefault03" required>

                </div>


                <div class="col-md-12">
                  <label for="validationDefault03" class="form-label">Product Detail</label>
                  <input type="text" class="form-control" name="p_detail" id="validationDefault03" required>
                </div>
                <div class="col-md-12">
                  <label for="validationDefault04" class="form-label"> categories</label>
                 <select required name="p_cat" class="form-control" id="validationDefault03">
                  
    <?php 
    
    $qery_p_d = "SELECT * FROM category";
    $sql = mysqli_query($connect, $qery_p_d);

    if (mysqli_num_rows($sql)) {
        while ($sql_a = mysqli_fetch_assoc($sql)) {
           ?>
           <option value="<?php echo  $sql_a['id']; ?>" ><?php echo  $sql_a['c_name']; ?></option>

           <?php } }?>
               
          </select>
          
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
