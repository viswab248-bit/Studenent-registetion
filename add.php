<?php
session_start();
   $connection = mysqli_connect("localhost","root","");
    $db = mysqli_select_db($connection,"dbcrud");

    if(isset($_POST['save_data']))
        {
          $name = $_POST['name'];
          $address = $_POST['address'];
         $mobile = $_POST['mobile'];
         $genter = $_POST['genter'];

           $sql = "insert into student(name,address,mobile,genter)values(' $name',' $address',' $mobile','$genter')";

           if(mysqli_query($connection,$sql))
           {
                $_SESSION['status'] ="Data is add successfully....";
                echo '<script>location.replace("index.php")</script>';  
           }
           else
           {
                $_SESSION['status'] ="Data is add not successfully....";
                echo '<script>location.replace("index.php")</script>';  
           }
        }
?>
