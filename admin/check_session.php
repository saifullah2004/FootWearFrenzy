<?php 
session_start();
if(isset($_SESSION["user_login_id"])){

}
else{
    ?>
    <script>
        window.location.href='login.php';
    </script>
    <?php
} 

?>