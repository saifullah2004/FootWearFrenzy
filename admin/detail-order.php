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
        <th>Order ID</th>
        <th>User ID</th>
        <th>Order No</th>
        <th>Date</th>
        <th>Total item</th>
        <th>Total Amount</th>
        <th>Status</th>
        <th>Action</th>
        

    </tr>
    <?php 
    include ('db.php');
    $qery_p_d = "SELECT * FROM orders ";
    $sql = mysqli_query($connect, $qery_p_d);

    if (mysqli_num_rows($sql)) {
        while ($sql_a = mysqli_fetch_assoc($sql)) {
    ?>
    <tr>
    <td> <?php echo $sql_a['id'] ?></td>
        <td> <?php echo $sql_a['userid'] ?></td>
        <td> <?php echo $sql_a['orderno']?></td>
        <td> <?php echo $sql_a['date'] ?></td>
        <td> <?php echo $sql_a['total_items'] ?></td>
        
        <td> <?php echo $sql_a['total_amount'] ?></td>
        <td> <?php echo $sql_a['status'] ?></td>
      
       <td>
         <a href="update-order.php?myid=<?php echo $sql_a['id'] ?>">
           <button class="btn btn-sm btn-success">Update</button>
         </a>

         <form action="" method="POST" onsubmit="return confirm('Are you sure you want to delete this record?')">

            <input type="hidden"  value="<?php echo $sql_a['id'];?>" name="id">

													
													
            <button name="del_btn" class="btn btn-sm btn-danger">Delete</button>

											</form>				
													
       </td>						

    </tr>
    <?php 
        }
    } else {
        echo 'hello';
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