<?php 

include('check_session.php');
$session_u_id=$_SESSION['user_login_id'];

include('db.php');
if (isset($_POST['del_btn'])) {
  // code...

  $del_id=$_POST['id'];

  $d="DELETE FROM limited_offer WHERE id='$del_id'";
  mysqli_query($connect,$d);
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
      <h1>Product Details</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item">Product</li>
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
        <th>Product ID</th>
        <th>Product Name</th>
        <th>Product Price</th>
        <th>Discount Price</th>
        <th>Product Picture</th>
        <th>Product Detail</th>
        <th>Product Stock</th>
        <th>Product Offer</th>
        <th> Category</th>
        
        
        <th>Action</th>

    </tr>
    <?php 
    include ('db.php');
    $qery_p_d = "SELECT * FROM limited_offer ";
    $sql = mysqli_query($connect, $qery_p_d);

    if (mysqli_num_rows($sql)) {
        while ($sql_a = mysqli_fetch_assoc($sql)) {
         $parent_id= $sql_a['p_cat'];

         $perent_q=" SELECT * FROM category WHERE id='$parent_id'";
         $result_parent=mysqli_query($connect,$perent_q);
         $row_parent = mysqli_fetch_assoc($result_parent);

        
    ?>
    <tr>
    <td> <?php echo $sql_a['id'] ?></td>
        <td> <?php echo $sql_a['p_name'] ?></td>
        <td> <?php echo $sql_a['p_price']?></td>
        <td> <?php echo $sql_a['p_discount_price'] ?></td>
        <td>
          <img style="width: 2cm;
          height:2cm
          " src="<?php echo "upload-images/limited-offer/" .$sql_a['p_pic'] ?>" alt="image" >
        </td>
        <td> <?php echo $sql_a['p_detail'] ?></td>
        <td> <?php echo $sql_a['p_stock'] ?></td>
        <td> <?php echo $sql_a['persent_off'] ?></td>
        <td  > <?php echo $sql_a['p_cat'];?></td>
      
       <td>
         <a href="update-limited_offer.php?myid=<?php echo $sql_a['id'] ?>">
           <button class="btn btn-sm btn-success">Update</button>
         </a>

         <form action="" method="POST" onsubmit="return confirm('Are you sure you want to delete this record?')">

            <input type="hidden"  value="<?php echo $sql_a['id'];?>" name="id">

													
													
            <button name="del_btn" onclick="return confirm('Do you want to delete this record ?');" class="btn btn-sm btn-danger">Delete</button>

											</form>				
													
       </td>						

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