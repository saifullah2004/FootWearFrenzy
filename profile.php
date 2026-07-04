<?php 
     include('check_session.php');

     $session_u_id=$_SESSION['user_login_id'];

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
      
      <!-- mobile menu area start -->
      <?php include('mobile-menu.php'); ?>
     
      <!-- mobile menu area end -->

      <!-- search area start -->
      <section class="tp-search-area">
         <div class="container">
            <div class="row">
               <div class="col-xl-12">
                  <div class="tp-search-form">
                     <div class="tp-search-close text-center mb-20">
                        <button class="tp-search-close-btn tp-search-close-btn"></button>
                     </div>
                     <form action="#">
                        <div class="tp-search-input mb-10">
                           <input type="text" placeholder="Search for product...">
                           <button type="submit"><i class="flaticon-search-1"></i></button>
                        </div>
                        <div class="tp-search-category">
                           <span>Search by : </span>
                           <a href="#">Men, </a>
                           <a href="#">Women, </a>
                           <a href="#">Children, </a>
                           <a href="#">Shirt, </a>
                           <a href="#">Demin</a>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- search area end -->

      <!-- cart mini area start -->
      
      <!-- header area start -->
     <?php include('header.php'); 
     
     
     ?>
      
      <!-- header area end -->

      <main>

        <!-- profile area start -->
        <section class="profile__area pt-120 pb-120">
         <div class="container">
            <div class="profile__inner p-relative">
               <div class="profile__shape">
                  <img class="profile__shape-1" src="assets/img/login/laptop.png" alt="" >
                  <img class="profile__shape-2" src="assets/img/login/man.png" alt="" >
                  <img class="profile__shape-3" src="assets/img/login/shape-1.png" alt="" >
                  <img class="profile__shape-4" src="assets/img/login/shape-2.png" alt="" >
                  <img class="profile__shape-5" src="assets/img/login/shape-3.png" alt="" >
                  <img class="profile__shape-6" src="assets/img/login/shape-4.png" alt="" >
               </div>
               <div class="row">
                  <div class="col-xxl-4 col-lg-4">
                     <div class="profile__tab mr-40">
                        <nav>
                           <div class="nav nav-tabs tp-tab-menu flex-column" id="profile-tab" role="tablist">
                              <button class="nav-link active" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="false"><span><i class="fa-regular fa-user-pen"></i></span>Profile</button>
                              <!-- <button class="nav-link" id="nav-address-tab" data-bs-toggle="tab" data-bs-target="#nav-address" type="button" role="tab" aria-controls="nav-address" aria-selected="false"><span><i class="fa-light fa-location-dot"></i></span> Address </button> -->
                              <button class="nav-link" id="nav-order-tab" data-bs-toggle="tab" data-bs-target="#nav-order" type="button" role="tab" aria-controls="nav-order" aria-selected="false"><span><i class="fa-light fa-clipboard-list-check"></i></span> My Orders </button>
                              <!-- <button class="nav-link" id="nav-notification-tab" data-bs-toggle="tab" data-bs-target="#nav-notification" type="button" role="tab" aria-controls="nav-notification" aria-selected="false"><span><i class="fa-regular fa-bell"></i></span> Notification</button> -->
                              <button class="nav-link" id="nav-password-tab" data-bs-toggle="tab" data-bs-target="#nav-password" type="button" role="tab" aria-controls="nav-password" aria-selected="false"><span><i class="fa-regular fa-lock"></i></span> Change Password</button>
                              <span id="marker-vertical" class="tp-tab-line d-none d-sm-inline-block"></span>
                           </div>
                        </nav>
                     </div>
                  </div>
                  <div class="col-xxl-8 col-lg-8">
                     <div class="profile__tab-content">
                        <div class="tab-content" id="profile-tabContent">
                           <div class="tab-pane fade show active" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                              <div class="profile__main">
                                 <div class="profile__main-top pb-80">
                                    <div class="row align-items-center">
                                       <div class="col-md-6">
                                          <div class="profile__main-inner d-flex flex-wrap align-items-center">
                                           
                                             <div class="profile__main-content">
                                                <h4 class="profile__main-title">Welcome !</h4>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-md-6">
                                          <div class="profile__main-logout text-sm-end">
                                             <a href="logout.php" class="tp-logout-btn">Logout</a>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="profile__main-info">
                                    <div class="row gx-3">
                                       
                                       <div class="col-md-3 col-sm-6">
                                          <div class="profile__main-info-item">
                                             <div class="profile__main-info-icon">

                                             
<?php
                                       $q_n_o="SELECT * FROM orders WHERE user_id='$session_u_id' ";
                                       $result_n_o=mysqli_query($connect,$q_n_o);
                                       $row_n_o=mysqli_num_rows($result_n_o);?>
                                                <span>
                                                   <span class="profile-icon-count profile-order"><?php echo $row_n_o; ?></span>
                                                  <svg viewBox="0 0 512 512"><path d="M472.916,224H448.007a24.534,24.534,0,0,0-23.417-18H398V140.976a6.86,6.86,0,0,0-3.346-6.062L207.077,26.572a6.927,6.927,0,0,0-6.962,0L12.48,134.914A6.981,6.981,0,0,0,9,140.976V357.661a7,7,0,0,0,3.5,6.062L200.154,472.065a7,7,0,0,0,3.5.938,7.361,7.361,0,0,0,3.6-.938L306,415.108v41.174A29.642,29.642,0,0,0,335.891,486H472.916A29.807,29.807,0,0,0,503,456.282v-202.1A30.2,30.2,0,0,0,472.916,224Zm-48.077-4A10.161,10.161,0,0,1,435,230.161v.678A10.161,10.161,0,0,1,424.839,241H384.161A10.161,10.161,0,0,1,374,230.839v-.678A10.161,10.161,0,0,1,384.161,220ZM203.654,40.717l77.974,45.018L107.986,185.987,30.013,140.969ZM197,453.878,23,353.619V153.085L197,253.344Zm6.654-212.658-81.668-47.151L295.628,93.818,377.3,140.969ZM306,254.182V398.943l-95,54.935V253.344L384,153.085V206h.217A24.533,24.533,0,0,0,360.8,224H335.891A30.037,30.037,0,0,0,306,254.182Zm183,202.1A15.793,15.793,0,0,1,472.916,472H335.891A15.628,15.628,0,0,1,320,456.282v-202.1A16.022,16.022,0,0,1,335.891,238h25.182a23.944,23.944,0,0,0,23.144,17H424.59a23.942,23.942,0,0,0,23.143-17h25.183A16.186,16.186,0,0,1,489,254.182Z"/><path d="M343.949,325h7.327a7,7,0,1,0,0-14H351V292h19.307a6.739,6.739,0,0,0,6.655,4.727A7.019,7.019,0,0,0,384,289.743v-4.71A7.093,7.093,0,0,0,376.924,278H343.949A6.985,6.985,0,0,0,337,285.033v32.975A6.95,6.95,0,0,0,343.949,325Z"/><path d="M344,389h33a7,7,0,0,0,7-7V349a7,7,0,0,0-7-7H344a7,7,0,0,0-7,7v33A7,7,0,0,0,344,389Zm7-33h19v19H351Z"/><path d="M351.277,439H351V420h18.929a7.037,7.037,0,0,0,14.071.014v-6.745A7.3,7.3,0,0,0,376.924,406H343.949A7.191,7.191,0,0,0,337,413.269v32.975A6.752,6.752,0,0,0,343.949,453h7.328a7,7,0,1,0,0-14Z"/><path d="M393.041,286.592l-20.5,20.5-6.236-6.237a7,7,0,1,0-9.9,9.9l11.187,11.186a7,7,0,0,0,9.9,0l25.452-25.452a7,7,0,0,0-9.9-9.9Z"/><path d="M393.041,415.841l-20.5,20.5-6.236-6.237a7,7,0,1,0-9.9,9.9l11.187,11.186a7,7,0,0,0,9.9,0l25.452-25.452a7,7,0,0,0-9.9-9.9Z"/><path d="M464.857,295H420.891a7,7,0,0,0,0,14h43.966a7,7,0,0,0,0-14Z"/><path d="M464.857,359H420.891a7,7,0,0,0,0,14h43.966a7,7,0,0,0,0-14Z"/><path d="M464.857,423H420.891a7,7,0,0,0,0,14h43.966a7,7,0,0,0,0-14Z"/></svg>
                                                </span>
                                             </div>
                                             <h4 class="profile__main-info-title">Orders</h4>
                                          </div>
                                       </div>
                                      
                                      
                                    </div>
                                 </div>
                              </div>
                           </div>













                           <div class="tab-pane fade" id="nav-password" role="tabpanel" aria-labelledby="nav-password-tab">
                              <div class="profile__password">
                                
                              
                              <?php include ('admin/db.php');



if (isset($_POST['update_btn'])) {
   $n_password=$_POST['new_pass'];
   $c_password=$_POST['con_new_pass'];
   $newpass_1=md5($n_password);
   $newpass_2=md5($c_password);
   
 if ($newpass_1==$newpass_2) {
   
 
   $q_u="UPDATE user SET password='$newpass_1'";
   $result_u=mysqli_query($connect,$q_u);
   if ($result_u) {
       ?>
       <script>
           alert('Passwoord Update Sucessfully !');
           window.location.href='';
       </script>
       <?php
   }
   
  
}
else {
   ?>
   <script>
       alert('Please Enter Same Password !');
   
   </script>
   <?php
}

}

 ?>
                              
                              
                              
                              <form action="" method="post">
                                    <div class="row">
                                     
                                       <div class="col-xxl-6 col-md-6">
                                          <div class="tp-profile-input-box">
                                             <div class="tp-profile-input">
                                                <input name="new_pass" id="new_pass" type="password">
                                             </div>
                                             <div class="tp-profile-input-title">
                                                <label for="new_pass">New Password</label>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-xxl-6 col-md-6">
                                          <div class="tp-profile-input-box">
                                             <div class="tp-profile-input">
                                                <input name="con_new_pass" id="con_new_pass" type="password">
                                             </div>
                                             <div class="tp-profile-input-title">
                                                <label for="con_new_pass">Confirm Password</label>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-xxl-6 col-md-6">
                                          <div class="profile__btn">
                                             <button type="submit" name="update_btn" class="tp-btn">Update</button>
                                          </div>
                                       </div>
                                    </div>
                                 </form>









                              </div>
                           </div>
                           














                           <!-- order -->



                           <div class="tab-pane fade" id="nav-order" role="tabpanel" aria-labelledby="nav-order-tab">
                              <div class="profile__ticket table-responsive">
                                 <table class="table">
                                    <thead>
                                       <tr>
                                          <th scope="col">Order Id</th>
                                          
                                          <th scope="col">Total Product </th>
                                          <th scope="col">Total Amount </th>
                                          <th scope="col">Address </th>
                                          <th scope="col">Date </th>
                                          <th scope="col">Status</th>
                                          
                                          <th scope="col">Action</th>
                                          
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php
                                      if (isset($_POST['approved'])) {
                                       $u_m_o="UPDATE orders SET status='approved' WHERE  user_id='$session_u_id' and status='pending'";
                                       $res_m_o=mysqli_query($connect,$u_m_o);
                                       if ($res_m_o) {
                                          ?> 
                                          <script>
                                             alert('Order Approved Sucessfully')
                                          </script>
                                          <?php
                                       }
                                       else {
                                          ?> 
                                          <script>
                                             alert('Order is Already Approved ')
                                          </script>
                                          <?php
                                       }
                                      }



                                      if (isset($_POST['decline'])) {
                                       $u_m_o="UPDATE orders SET status='decline' WHERE  user_id='$session_u_id' and status='pending'";
                                       $res_m_o=mysqli_query($connect,$u_m_o);
                                       if ($res_m_o) {
                                          ?> 
                                          <script>
                                             alert('Order Decline Sucessfully')
                                          </script>
                                          <?php
                                       }
                                       else {
                                          ?> 
                                          <script>
                                             alert('Order is Already Declined ')
                                          </script>
                                          <?php
                                       }
                                      }

  

                                       $q_m_o="SELECT * FROM orders WHERE user_id='$session_u_id' ";
                                       $result_m_o=mysqli_query($connect,$q_m_o);
                                       while ($row_m_o=mysqli_fetch_assoc($result_m_o)) {
                                          $status=$row_m_o['status'];
                                          $pending='pending';
                                       
                                       ?>
                                       <tr>
                                          <th scope="row"> #<?php echo $row_m_o['order_no'] ?></th>
                                          <td data-info="title"><?php echo $row_m_o['total_item'] ?></td>
                                          <td data-info="title"><?php echo $row_m_o['total_amount'] ?></td>
                                          <td data-info="title"><?php echo $row_m_o['address'] ?></td>
                                          <td data-info="title"><?php echo $row_m_o['date'] ?></td>
                                          <td data-info="title"><b> <?php echo $row_m_o['status']; ?></b></td>
                                          <td data-info="status pending">
                                             <?php if ($status==$pending) {
                                                # code...
                                             
                                             echo '
                                          <form action="" method="post">
                                          <button class="btn btn-success btn-sm" name="approved" type="submit">Approved</button>
                                       <button class="btn btn-danger btn-sm" name="decline" type="submit">Decline</button> 
                                    
                                       </form>';}
                                       ?>
                                    </td>
                                          
                                       </tr>
                                       <?php }?>
                                       
                                      
                                      
                                       
                                    </tbody>
                                 </table>
                              </div>
                           </div>
   
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
     </section>
     <!-- profile area end -->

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
