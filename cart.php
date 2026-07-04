<?php 
include('admin/db.php');
include('check_session.php');

$session_u_id=$_SESSION['user_login_id'];
if (isset($_POST['del_btn'])) {
   $id= $_POST['id'];

   $q_d="DELETE FROM add_to_cart WHERE id='$id'";
   mysqli_query($connect, $q_d);
}


?>

<!doctype html>
<html class="no-js" lang="eng">
<?php include('head.php'); ?>

   <body>
      <!--[if lte IE 9]>
      <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
      <![endif]-->


      <!-- pre loader area start -->
      <div id="loading">
         <div id="loading-center">
            <div id="loading-center-absolute">
               <!-- loading content here -->
               <div class="tp-preloader-content">
                  <div class="tp-preloader-logo">
                     <div class="tp-preloader-circle">
                        <svg width="190" height="190" viewBox="0 0 380 380" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <circle stroke="#D9D9D9" cx="190" cy="190" r="180" stroke-width="6" stroke-linecap="round"></circle> 
                           <circle stroke="red" cx="190" cy="190" r="180" stroke-width="6" stroke-linecap="round"></circle> 
                       </svg>
                     </div>
                     <style>
   .pic{
      width: 2cm;
   }
</style>
                     <img style="width:160px;" class="pic"src="images/fevicon.png" alt="">
                  </div>
                  <h3 class="tp-preloader-title">Footwear Frenzy</h3>
                  <p class="tp-preloader-subtitle">Loading</p>
               </div>
            </div>
         </div>  
      </div>
      <!-- pre loader area end -->

      <!-- back to top start -->
      <div class="back-to-top-wrapper">
         <button id="back_to_top" type="button" class="back-to-top-btn">
            <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
               <path d="M11 6L6 1L1 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>               
         </button>
      </div>
      <!-- back to top end -->

      <!-- offcanvas area start -->
      
      <!-- offcanvas area end -->

      <!-- mobile menu area start -->
      <?php include('mobile-menu.php'); ?>
      
      <!-- mobile menu area end -->

      <!-- search area start -->
      
      <!-- search area end -->

      <!-- cart mini area start -->
     
      <!-- header area start -->
     <?php include('header.php');
     
     ?>
      
      <!-- header area end -->

      <main>

         <!-- breadcrumb area start -->
         <section class="breadcrumb__area include-bg pt-95 pb-50">
            <div class="container">
               <div class="row">
                  <div class="col-xxl-12">
                     <div class="breadcrumb__content p-relative z-index-1">
                        <h3 class="breadcrumb__title">Shopping Cart</h3>
                        <div class="breadcrumb__list">
                           <span><a href="#">Home</a></span>
                           <span>Shopping Cart</span>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <!-- breadcrumb area end -->

         <!-- cart area start -->
         <section class="tp-cart-area pb-120">
            <div class="container">
               <div class="row">
                  <div class="col-xl-9 col-lg-8">
                     <div class="tp-cart-list mb-25 mr-30">
                        <table class="table">
                           <thead>
                             <tr>
                               <th colspan="2" class="tp-cart-header-product">Product</th>
                               <th class="tp-cart-header-price">Price</th>
                               <th class="tp-cart-header-quantity">Quantity</th>
                               <th></th>
                             </tr>
                           </thead>
                           <tbody>


                           <?php
$query_pd = "SELECT * FROM add_to_cart WHERE user_id='$session_u_id'";
$result = mysqli_query($connect, $query_pd);

while ($data = mysqli_fetch_assoc($result)) { 
   $p_id=$data['p_id'];
$sel="SELECT * FROM product WHERE id='$p_id'";
$query11=mysqli_query($connect,$sel);

$row = mysqli_fetch_assoc($query11);

   
   ?>
                              <tr>
                                 <!-- img -->
                                 <td class="tp-cart-img"> <img src="<?php echo "admin/upload-images/product/" .$row['p_pic'] ?>" alt=""></td>
                                 <!-- title -->
                                 
                                 <td class="tp-cart-title" value="<?php echo $row['id'] ?>">
            <?php echo $row['p_name'] ?></td>
                                 <!-- price -->
                                 <td class="tp-cart-price"><span><?php echo  $row['p_price']; ?></span></td>
                                 <!-- quantity -->
                                 <td class="tp-cart-quantity">
                                    <div class="tp-product-quantity mt-10 mb-10">
                                       
                                       <input type="number" disabled name="p_quantity" class="tp-cart-input" value="<?php echo  $data['p_quantity']; ?>">

                                      
                                    </div>
                                 </td>

                                 <!-- action -->
                                 <form action="" method="post">
                                 <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

                                 <td class="tp-cart-action">
                                    <button class="tp-cart-action-btn" type="submit" name="del_btn" onclick="return confirm('Are You to Delete this Record !'); " >
                                       <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path fill-rule="evenodd" clip-rule="evenodd" d="M9.53033 1.53033C9.82322 1.23744 9.82322 0.762563 9.53033 0.46967C9.23744 0.176777 8.76256 0.176777 8.46967 0.46967L5 3.93934L1.53033 0.46967C1.23744 0.176777 0.762563 0.176777 0.46967 0.46967C0.176777 0.762563 0.176777 1.23744 0.46967 1.53033L3.93934 5L0.46967 8.46967C0.176777 8.76256 0.176777 9.23744 0.46967 9.53033C0.762563 9.82322 1.23744 9.82322 1.53033 9.53033L5 6.06066L8.46967 9.53033C8.76256 9.82322 9.23744 9.82322 9.53033 9.53033C9.82322 9.23744 9.82322 8.76256 9.53033 8.46967L6.06066 5L9.53033 1.53033Z" fill="currentColor"/>
                                       </svg>
                                       <span>Remove</span>
                                    </button>
                                 </td>
                                 </form>
                              </tr>

<?php }?>


                           </tbody>
                         </table>
                     </div>
                     
                  </div>


                  <?php 
                  $q = "SELECT * FROM add_to_cart WHERE user_id='$session_u_id'";
                  $datab = mysqli_query($connect, $q);
                  $totalSum = 0;
                  
                  while ($rdata = mysqli_fetch_assoc($datab)) {
                      $p_price = floatval($rdata['p_price']); // Convert to float
                      $p_quantity = intval($rdata['p_quantity']); // Convert to integer
                  
                      $total = $p_price * $p_quantity;
                      $totalSum += $total;
                  
                      // Store the id in a variable
                      $productId = $rdata['id'];
                  }
                  ?>


                  <div class="col-xl-3 col-lg-4 col-md-6">
                     <div class="tp-cart-checkout-wrapper">
                       
                        <div class="tp-cart-checkout-shipping">
                           

                           <div class="tp-cart-checkout-shipping-option-wrapper">
                              
                             
                              
                                 
                                 <label for="free_shipping">Free shipping</label>
                           
                           </div>
                        </div>
                        <div class="tp-cart-checkout-total d-flex align-items-center justify-content-between">
                           <span>Total</span>
                           <span><?php echo $totalSum; ?></span>
                        </div>

                        <?php 
                        if(isset($_POST['update_btn'])){
                           $up_date="UPDATE product SET p_stock=p_stock-'$p_quantity'";
                           $sql_u=mysqli_query($connect,$up_date);
                        }
                        ?>
                        <div class="tp-cart-checkout-proceed">
                          <form method="post">
                        <button type="submit" name="update_btn" >
                           <a href="checkout.php?id=<?php echo $productId; ?>" class="tp-cart-checkout-btn w-100">Proceed to Checkout</a></button></form>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <!-- cart area end -->

      </main>
      

      <!-- footer area start -->
      <?php include('footer.php'); ?>c
     
      <!-- footer area end -->



      <!-- JS here -->
      <script src="assets/js/vendor/jquery.js"></script>
      <script src="assets/js/vendor/waypoints.js"></script>
      <script src="assets/js/bootstrap-bundle.js"></script>
      <script src="assets/js/meanmenu.js"></script>
      <script src="assets/js/swiper-bundle.js"></script>
      <script src="assets/js/slick.js"></script>
      <script src="assets/js/range-slider.js"></script>
      <script src="assets/js/magnific-popup.js"></script>
      <script src="assets/js/nice-select.js"></script>
      <script src="assets/js/purecounter.js"></script>
      <script src="assets/js/countdown.js"></script>
      <script src="assets/js/wow.js"></script>
      <script src="assets/js/isotope-pkgd.js"></script>
      <script src="assets/js/imagesloaded-pkgd.js"></script>
      <script src="assets/js/ajax-form.js"></script>
      <script src="assets/js/main.js"></script>
   </body>

</html>
