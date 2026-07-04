<?php 
include ('admin/db.php');


if (isset($_POST['reg_btn'])) {
    $first_name= mysqli_real_escape_string($connect,$_POST['first_name']);
    $last_name= mysqli_real_escape_string($connect,$_POST['last_name']);
    $email=mysqli_real_escape_string($connect,$_POST['email']);
    $country=mysqli_real_escape_string($connect,$_POST['country']);
    $phone_no=mysqli_real_escape_string($connect,$_POST['phone_no']);
    $f_password=mysqli_real_escape_string($connect,$_POST['f_password']);
    $c_password=mysqli_real_escape_string($connect,$_POST['c_password']);
    $newpass_1=md5($f_password);
    $newpass_2=md5($c_password);
$query_s="SELECT * FROM user WHERE email='$email'";
$result_s=mysqli_query($connect,$query_s);
$row_s=mysqli_num_rows($result_s)>0;

if ($row_s) {
    ?>
    <script>
        alert(' This Email is Already Exist !');
    </script>
    <?php
}
else{

    if ($newpass_1==$newpass_2) {

        $user_no=rand(0,1000000);
        $query_insert="INSERT INTO user(first_name,last_name,email,country,phone_no,password,user_no) VALUES('$first_name','$last_name','$email','$country','$phone_no','$newpass_1','$user_no')";
        $result_insert=mysqli_query($connect,$query_insert);
        if($result_insert){


     ?>
            <script type="text/javascript">
                window.location.href='login.php';
            </script>
        <?php

        }
    }
    else{
        ?>
        <script>
            alert(' Please Enter Same Password !');
        </script>
        <?php
    }
}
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
      <div class="offcanvas__area">
         <div class="offcanvas__wrapper">
            <div class="offcanvas__close">
               <button class="offcanvas__close-btn offcanvas-close-btn">
                  <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                     <path d="M11 1L1 11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                     <path d="M1 1L11 11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                 </svg>
               </button>
            </div>
            <div class="offcanvas__content">
               <div class="offcanvas__top mb-70 d-flex justify-content-between align-items-center">
                  <div class="offcanvas__logo logo">
                     <a href="index.php">
                        <img src="assets/img/logo/logo.svg" alt="logo">
                     </a>
                  </div>
               </div>
               <div class="offcanvas__category pb-40">
                  
                  <div class="tp-category-mobile-menu">
                     
                  </div>
               </div>
               <div class="tp-main-menu-mobile fix mb-40"></div>

               <div class="offcanvas__contact align-items-center d-none">
                  <div class="offcanvas__contact-icon mr-20">
                     <span>
                        <img src="assets/img/icon/contact.png" alt="">
                     </span>
                  </div>
                  
               </div>
             
            </div>
            
         </div>
      </div>
      
      <!-- offcanvas area end -->

      <!-- mobile menu area start -->
     
      <!-- mobile menu area end -->

      <!-- search area start -->

      <!-- search area end -->

      <!-- cart mini area start -->
 
     <!-- cart mini area end -->

      <!-- header area start -->
   
     
      <!-- header area end -->

      <main>

         <!-- breadcrumb area start -->
         <section class="breadcrumb__area include-bg text-center pt-95 pb-50">
            <div class="container">
               <div class="row">
                  <div class="col-xxl-12">
                     <div class="breadcrumb__content p-relative z-index-1">
                        <h3 class="breadcrumb__title">Register Now</h3>
                        
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <!-- breadcrumb area end -->

         <!-- login area start -->
         <section class="tp-login-area pb-140 p-relative z-index-1 fix">
            <div class="tp-login-shape">
               <img class="tp-login-shape-1" src="assets/img/login/login-shape-1.png" alt="">
               <img class="tp-login-shape-2" src="assets/img/login/login-shape-2.png" alt="">
               <img class="tp-login-shape-3" src="assets/img/login/login-shape-3.png" alt="">
               <img class="tp-login-shape-4" src="assets/img/login/login-shape-4.png" alt="">
            </div>
            <div class="container">
               <div class="row justify-content-center">
                  <div class="col-xl-6 col-lg-8">
                     <div class="tp-login-wrapper">
                       
                        <div class="tp-login-option">
                           






                           <form action="" method="post">
                           <div class="tp-login-input-wrapper">
                              <div class="tp-login-input-box">
                                 <div class="tp-login-input">
                                    <input required id="name" name="first_name" type="text" placeholder="firstname">
                                 </div>
                                 <div class="tp-login-input-title">
                                    <label for="name">First Name</label>
                                 </div>
                              </div>



                              <div class="tp-login-input-box">
                                 <div class="tp-login-input">
                                    <input required id="name" name="last_name" type="text" placeholder="last name">
                                 </div>
                                 <div class="tp-login-input-title">
                                    <label for="name">Last Name</label>
                                 </div>
                              </div>


                              
                              <div class="tp-login-input-box">
                                 <div class="tp-login-input">
                                    <input required id="email" name="email" type="email" placeholder="abc@mail.com">
                                 </div>
                                 <div class="tp-login-input-title">
                                    <label for="email">Your Email</label>
                                 </div>
                              </div>


                              <div class="tp-login-input-box">
                                 <div class="tp-login-input">
                                    <input required id="name" name="phone_no" type="text" placeholder="65644745">
                                 </div>
                                 <div class="tp-login-input-title">
                                    <label for="name">Phone No</label>
                                 </div>
                              </div>
                              

                              <div class="tp-login-input-box">
                                 <div class="tp-login-input">
                                    <input required id="name" name="country" type="text" placeholder="country">
                                 </div>
                                 <div class="tp-login-input-title">
                                    <label for="name">Country</label>
                                 </div>
                              </div>




                              <div class="tp-login-input-box">
                                 <div class="tp-login-input">
                                    <input required id="tp_password" name="f_password" type="password" placeholder="********">
                                 </div>
                                 <div class="tp-login-input-eye" id="password-show-toggle">
                                    <span id="open-eye" class="open-eye">
                                       <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M1 6.77778C1 6.77778 3.90909 1 9 1C14.0909 1 17 6.77778 17 6.77778C17 6.77778 14.0909 12.5556 9 12.5556C3.90909 12.5556 1 6.77778 1 6.77778Z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                          <path d="M9.00018 8.94466C10.2052 8.94466 11.182 7.97461 11.182 6.77799C11.182 5.58138 10.2052 4.61133 9.00018 4.61133C7.79519 4.61133 6.81836 5.58138 6.81836 6.77799C6.81836 7.97461 7.79519 8.94466 9.00018 8.94466Z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                       </svg>
                                    </span>
                                  
                                 </div>
                                 <div class="tp-login-input-title">
                                    <label for="tp_password">Password</label>
                                 </div>
                              </div>










                              <div class="tp-login-input-box">
                                 <div class="tp-login-input">
                                    <input required id="tp_password" name="c_password" type="password" placeholder="*******">
                                 </div>
                                 <div class="tp-login-input-eye" id="password-show-toggle">
                                    <span id="open-eye" class="open-eye">
                                       <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M1 6.77778C1 6.77778 3.90909 1 9 1C14.0909 1 17 6.77778 17 6.77778C17 6.77778 14.0909 12.5556 9 12.5556C3.90909 12.5556 1 6.77778 1 6.77778Z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                          <path d="M9.00018 8.94466C10.2052 8.94466 11.182 7.97461 11.182 6.77799C11.182 5.58138 10.2052 4.61133 9.00018 4.61133C7.79519 4.61133 6.81836 5.58138 6.81836 6.77799C6.81836 7.97461 7.79519 8.94466 9.00018 8.94466Z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                       </svg>
                                    </span>
                                    
                                 </div>
                                 <div class="tp-login-input-title">
                                    <label for="tp_password">Confirm Password</label>
                                 </div>
                              </div>













                           </div>
                           <div class="tp-login-suggetions d-sm-flex align-items-center justify-content-between mb-20">
                              <div class="tp-login-remeber">
                                 <input required id="remeber" type="checkbox">
                                 <label for="remeber">I accept the terms of the Service & <a href="#">Privacy Policy</a>.</label>
                              </div>
                           </div>
                           <div class="tp-login-bottom">
                              
                              <button type="submit" class="btn btn-success" name="reg_btn" >Sign up</button>
                           </div>
</form>
<div class="tp-login-top text-center mb-30">
                     
                           <p>Alredy have an account? <span><a href="login.php">Login</a></span></p>
                        </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <!-- login area end -->

      </main>
      

      <!-- footer area start -->
      
     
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
