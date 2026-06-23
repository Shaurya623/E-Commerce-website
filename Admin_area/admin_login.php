<?php include('../includes/connect.php');
include('../functions/common_function.php');
@session_start();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
     <!-- bootstrap css link-->
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">

<!-- font awesome link -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<style>
    body{
        overflow: hidden;
    }
</style>
</head>
<body>
    <div class="container-fluid m-3">
    <h2 class="text-center mb-4">Admin Login</h2>
    <div class="row d-flex justify-content-center">
        <div class="col-lg-5 col-xl-5">
            <img src="../img/mylogo2.jpg" alt="Admin Login" class="img-fluid">
        </div>

        <div class="col-lg-6 col-xl-4 mt-4">
           <form action="" method="post">
            <div class="form-outline mb-4">
                <label for="admin_name" class="form-label">Admin Name</label>
                <input type="text" id="admin_name" name="admin_name" placeholder="Enter your admin_name" required="required" class="form-control">
            </div>
            
            <div class="form-outline mb-4">
                <label for="admin_password" class="form-label">Password</label>
                <input type="password" id="admin_password" name="admin_password" placeholder="Enter your admin_password" required="required" class="form-control">
            </div>

            <div>
                <input type="submit" class="bg-info py-2 px-3 border-0" name="admin_login" value="Login">
                <p class="small mt-2 pt-1"><b>Don't you have an account ?<a href="admin_registration.php" class="text-danger"> Register</b></a></p>

                <!-- go home button in adminn login page to click and back to home page -->
                <a href='../index.php' class='btn btn-secondary mt-4'>Go Home</a>

            </div>
           </form>
        </div>
    </div>
    </div>
</body>
</html>

<?php

if(isset($_POST['admin_login'])){
    $admin_name=$_POST['admin_name'];
    $admin_password=$_POST['admin_password'];
    
    $select_query="Select * from `admin_table` where admin_name='$admin_name'";
    $result=mysqli_query($con,$select_query);
    $row_count=mysqli_num_rows($result);
    $row_data=mysqli_fetch_assoc($result);



    if($row_count>0){
        $_SESSION['admin_name']=$admin_name;
        if(password_verify($admin_password,$row_data['admin_password'])){
           // echo "<script>alert('Login successful')</script>";

           if($row_count==1 and $row_count_cart==0){
            $_SESSION['admin_name']=$admin_name;
            echo "<script>alert('Admin Login successful')</script>";
            echo "<script>window.open('index.php','_self')</script>";
           }

        }else{
            echo "<script>alert('Invalid Credentials')</script>";
        }
    }else{
        echo "<script>alert('Invalid Credentials')</script>";
    }
}
?>