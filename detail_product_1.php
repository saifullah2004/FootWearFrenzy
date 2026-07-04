<?php 
include('admin/db.php');
include('check_session.php');

$get_p_id=$_GET['p_id'];

$session_u_id=$_SESSION['user_login_id'];
if (isset($_POST['add_to_cart'])) {
   $p_id = $_POST['p_id'];
   $p_price = $_POST['p_price'];
   $p_quantity = $_POST['p_quantity'];
   
   $sqla = "SELECT * FROM add_to_cart WHERE p_id='$get_p_id'";
   $fa = mysqli_query($connect, $sqla);

   if (mysqli_num_rows($fa) > 0) {
       echo '<script type="text/javascript">alert("This Product already exists in your cart.");
       window.location.href = '';
       </script>';
   } else {
       $sqlb = "INSERT INTO add_to_cart(p_id,p_price,p_quantity,user_id) VALUES ('$p_id','$p_price','$p_quantity','$session_u_id')";
       $fs = mysqli_query($connect, $sqlb);

       if ($fs) {
           ?>
           <script>
            alert(' Product Add to cart Sucessfully ');
               window.location.href = '';
           </script>
           <?php
       };
   }
}
?>








<!doctype html>
<html class="no-js" lang="eng">
   
<head>
      <meta charset="utf-8">
      <meta http-equiv="x-ua-compatible" content="ie=edge">
      <title>Shofy - Multipurpose eCommerce HTML Template</title>
      <meta name="description" content="">
      <meta name="viewport" content="width=device-width, initial-scale=1">

      <!-- Place favicon.ico in the root directory -->
      <link rel="shortcut icon" type="image/x-icon" href="assets/img/logo/favicon.png">

      <!-- CSS here -->
      <link rel="stylesheet" href="assets/css/bootstrap.css">
      <link rel="stylesheet" href="assets/css/animate.css">
      <link rel="stylesheet" href="assets/css/swiper-bundle.css">
      <link rel="stylesheet" href="assets/css/slick.css">
      <link rel="stylesheet" href="assets/css/magnific-popup.css">
      <link rel="stylesheet" href="assets/css/font-awesome-pro.css">
      <link rel="stylesheet" href="assets/css/flaticon_shofy.css">
      <link rel="stylesheet" href="assets/css/spacing.css">
      <link rel="stylesheet" href="assets/css/main.css">
   </head>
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
                     <img src="assets/img/logo/preloader/preloader-icon.svg" alt="">
                  </div>
                  <h3 class="tp-preloader-title">Shofy</h3>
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
      <?php 
      include('mobile-menu.php');
      ?>
      <!-- mobile menu area end -->

      <!-- search area start -->
      
      <!-- search area end -->

      <!-- cart mini area start -->
      
     <!-- cart mini area end -->

      <!-- header area start -->
      <?php include('header.php');
      
      ?>
     
      <!-- header area end -->

      <main>

         <!-- breadcrumb area start -->
         <section class="breadcrumb__area breadcrumb__style-2 include-bg pt-50 pb-20">
            <div class="container">
               <div class="row">
                  <div class="col-xxl-12">
                     <div class="breadcrumb__content p-relative z-index-1">
                        <div class="breadcrumb__list has-icon">
                           <span class="breadcrumb-icon">
                              <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M1.42393 16H15.5759C15.6884 16 15.7962 15.9584 15.8758 15.8844C15.9553 15.8104 16 15.71 16 15.6054V6.29143C16 6.22989 15.9846 6.1692 15.9549 6.11422C15.9252 6.05923 15.8821 6.01147 15.829 5.97475L8.75305 1.07803C8.67992 1.02736 8.59118 1 8.5 1C8.40882 1 8.32008 1.02736 8.24695 1.07803L1.17098 5.97587C1.11791 6.01259 1.0748 6.06035 1.04511 6.11534C1.01543 6.17033 0.999976 6.23101 1 6.29255V15.6063C1.00027 15.7108 1.04504 15.8109 1.12451 15.8847C1.20398 15.9585 1.31165 16 1.42393 16ZM10.1464 15.2107H6.85241V10.6202H10.1464V15.2107ZM1.84866 6.48977L8.4999 1.88561L15.1517 6.48977V15.2107H10.9946V10.2256C10.9946 10.1209 10.95 10.0206 10.8704 9.94654C10.7909 9.87254 10.683 9.83096 10.5705 9.83096H6.42848C6.316 9.83096 6.20812 9.87254 6.12858 9.94654C6.04904 10.0206 6.00435 10.1209 6.00435 10.2256V15.2107H1.84806L1.84866 6.48977Z" fill="#55585B" stroke="#55585B" stroke-width="0.5"/>
                              </svg>
                           </span>
                           
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <!-- breadcrumb area end -->

         <!-- product details area start -->
         <section class="tp-product-details-area">
            <div class="tp-product-details-top pb-115">
               <div class="container">
                  <div class="row">
                    
                  
                  
                  
                  
                  
                  
                  
           <?php 
            $qery_p_d = "SELECT * FROM new_arrival WHERE id='$get_p_id' ";
            $sql = mysqli_query($connect, $qery_p_d);
            $sql_a = mysqli_fetch_assoc($sql);
            $p_c=$sql_a['p_cat'];

            $query_p_c="SELECT * FROM category WHERE id='$p_c'";
            $result_p_c=mysqli_query($connect,$query_p_c);
            $row_p_c=mysqli_fetch_assoc($result_p_c);
        
           ?>       
                  
                  <div class="col-xl-7 col-lg-6">
                        <div class="tp-product-details-thumb-wrapper tp-tab d-sm-flex">
                           
                           <div class="tab-content m-img" id="productDetailsNavContent">
                              <div class="tab-pane fade show active" id="nav-1" role="tabpanel" aria-labelledby="nav-1-tab" tabindex="0">
                                 <div class="tp-product-details-nav-main-thumb">
                                    <img src="<?php echo "admin/upload-images/new_arrival/" .$sql_a['p_pic'] ?>" alt="">
                                 </div>
                              </div>
                            
                             
                              
                            </div>
                        </div>
                     </div> <!-- col end -->
                     <div class="col-xl-5 col-lg-6">
                        <div class="tp-product-details-wrapper">
                           <div class="tp-product-details-category">
                              <span><?php echo $row_p_c['c_name']; ?></span>
                           </div>
                           <h3 class="tp-product-details-title"><?php echo $sql_a['p_name']; ?></</h3>
   
                           <!-- inventory details -->
                           <div class="tp-product-details-inventory d-flex align-items-center mb-10">
                              <div class="tp-product-details-stock mb-10">
                                 <span>In Stock</span>
                              </div>
                              <div class="tp-product-details-rating-wrapper d-flex align-items-center mb-10">
                                
                                 <div class="tp-product-details-reviews">
                                    <span>(<?php echo $sql_a['p_stock']; ?>)</span>
                                 </div>
                              </div>
                           </div>
                           <p><?php echo $sql_a['p_detail']; ?></p>
   
                           <!-- price -->
                           <div class="tp-product-details-price-wrapper mb-20">
                              <span class="tp-product-details-price old-price"><?php echo number_format($sql_a['p_price'],2); ?></span>
                              <span class="tp-product-details-price new-price"><?php echo number_format($sql_a['p_discount_price'],2); ?></span>
                           </div>
   
                           <!-- variations -->
                          
   
                           <form action="" method="post">
                           <!-- actions -->
                           <div class="tp-product-details-action-wrapper">
                              <h3 class="tp-product-details-action-title">Quantity</h3>
                              <div class="tp-product-details-action-item-wrapper d-flex align-items-center">
                                 <div class="tp-product-details-quantity">
                                    <div class="tp-product-quantity mb-15 mr-15">
                                      
                                       <input required class="tp-cart-input" name="p_quantity" type="number" placeholder="1" min="1" max="<?php echo $sql_a['p_stock']; ?>" >
                                       <input type="hidden" name="p_price" value="<?php echo $sql_a['p_price']; ?>">
                                       <input type="hidden" name="p_id" value="<?php echo $get_p_id ; ?>">

                                    </div>
                                 </div>
                                 <div class="tp-product-details-add-to-cart mb-15 w-100">
                                    
                                    <button name="add_to_cart" class="tp-product-details-add-to-cart-btn w-100">Add To Cart</button>
                                    </div>
                              </div>
                           </div>
                           
                           </form>
                          
                          
                           
                           
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            
         </section>
         <!-- product details area end -->

         <!-- related product area start -->
        
         <!-- related product area end -->

         

      </main>
      

      <!-- footer area start -->
      <?php include('footer.php'); ?>
     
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
