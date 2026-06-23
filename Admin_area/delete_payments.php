<?php

if(isset($_GET['delete_payments'])){
    $delete_payment=$_GET['delete_payments'];
   // echo $delete_id;

   //delete query

   $delete_payments="Delete from `user_payments` where order_id=$delete_payment";
   $result_payments=mysqli_query($con,$delete_payments);
   if($result_payments){
    echo "<script>alert('Payment deleted successfully')</script>";
    echo "<script>window.open('./index.php?list_payments','_self')</script>";
   }
}
?>