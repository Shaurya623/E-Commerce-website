<?php
include('../includes/connect.php');
session_start();
if(isset($_GET['order_id'])){
    $order_id=$_GET['order_id'];
    
    $select_data="Select * from `user_orders` where order_id=$order_id";
    $result=mysqli_query($con,$select_data);
    $row_fetch=mysqli_fetch_assoc($result);
    $invoice_number=$row_fetch['invoice_number'];
    $ammount_due=$row_fetch['ammount_due'];
}

if(isset($_POST['confirm_payment'])){
    $invoice_number=$_POST['invoice_number'];
    $ammount=$_POST['ammount'];
    $payment_mode=$_POST['payment_mode'];
    $insert_query="insert into `user_payments` (order_id,invoice_number,ammount,payment_mode)
    values ($order_id,$invoice_number,$ammount,'$payment_mode')";
    $result=mysqli_query($con,$insert_query);
    if($result){
        echo "<script>alert('Successfully completed the payment')</script>";
        // echo "<h3 class='text-center text-light'>Successfully completed the payment</h3>";
        echo "<script>window.open('profile.php?my_orders','_self')</script>";
    }
    $update_orders="update `user_orders` set order_status='Complete' where order_id=$order_id";
    $result_orders=mysqli_query($con,$update_orders);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <!-- bootstrap css link -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
</head>
<body class="bg-secondary">
<div class="container my-5">
    <h1 class="text-center text-light mb-3">Confirm Payment</h1>
        <form action="" method="post">
            
            <div class="form-outline my-4 text-center w-50 m-auto">
            <label for="" class=' text-light mt-4'>Invoice Number</label>
                <input type="text" class="form-control w-50 m-auto" name="invoice_number" value="<?php echo $invoice_number   ?>">
            </div>

            <div class="form-outline my-4 text-center w-50 m-auto">
                <label for="" class=' text-light mt-4'>Ammount</label>
                <input type="text" class="form-control w-50 m-auto" name="ammount" value="<?php echo $ammount_due   ?>">
            </div>

           
            <div class="form-outline my-4 text-center w-50 m-auto ">
            <label for="" class=' text-light mt-4'>Select Payment Mode</label><br>
                <select name="payment_mode" class="form-select w-50 ">
                    <!-- <option value="" disabled selected>Select Payment Mode</option> -->
                    <option >UPI</option>
                    <option >Netbanking</option>
                    <option >Paypal</option>
                    <option >Cash On Delivery</option>
                    <option >Pay Offline</option>
                </select>
            </div>

            <div class="form-outline my-4 text-center w-50 m-auto">
               <input type="submit" class="bg-info py-2 px-3 border-0 mt-4" value="Confirm" name="confirm_payment">
            </div>

        </form>
    </div>
    
</body>
</html>