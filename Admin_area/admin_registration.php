<?php include('../includes/connect.php');
include('../functions/common_function.php');
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Regitration</title>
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
    <h2 class="text-center mb-4">Admin Registration</h2>
    <div class="row d-flex justify-content-center">
        <div class="col-lg-5 col-xl-5">
            <img src="../img/mylogo2.jpg" alt="Admin Registration" class="img-fluid">
        </div>

        <!-- admin_name -->
        <div class="col-lg-6 col-xl-4 mt-4">
           <form action="" method="post">
            <div class="form-outline mb-4">
                <label for="admin_name" class="form-label">Admin Name</label>
                <input type="text" id="admin_name" name="admin_name" placeholder="Enter your name" required="required" class="form-control">
            </div>

            <!-- email -->
            <div class="form-outline mb-4">
                <label for="admin_email" class="form-label">Admin Email</label>
                <input type="email" id="admin_email" name="admin_email" placeholder="Enter your email" required="required" class="form-control">
            </div>
            
            <!-- password -->
            <div class="form-outline mb-4">
                <label for="admin_password" class="form-label">Admin Password</label>
                <input type="password" id="admin_password" name="admin_password" placeholder="Enter your password" required="required" class="form-control">
            </div>

            <!-- confirm password -->
            <div class="form-outline mb-4">
                <label for="confirm_admin_password" class="form-label">Confirm Admin Password</label>
                <input type="password" id="confirm_admin_password" name="confirm_admin_password" placeholder="Enter your confirm password" required="required" class="form-control">
            </div>

            <div>
                <input type="submit" class="bg-info py-2 px-3 border-0" name="admin_registration" value="Register">
                <p class="small mt-2 pt-1"><b>Do you have already an account ?<a href="admin_login.php" class="text-danger"> Login</b></a></p>
            </div>
           </form>
        </div>
    </div>
    </div>
</body>
</html>



<!-- php code -->
<?php
if(isset($_POST['admin_registration'])){
    $admin_name=$_POST['admin_name'];
    $admin_email=$_POST['admin_email'];
    $admin_password=$_POST['admin_password'];
    $hash_admin_password=password_hash($admin_password,PASSWORD_DEFAULT);
    $confirm_admin_password=$_POST['confirm_admin_password'];


    // select query
    $select_query="Select * from `admin_table` where admin_email='$admin_email'";
    $result=mysqli_query($con,$select_query);
    $rows_count=mysqli_num_rows($result);
    if($rows_count>0){
        echo "<script>alert('This Email already exist')</script>";
    }else if($admin_password!=$confirm_admin_password){
        echo "<script>alert('Passwords do not match')</script>";
    }
    
    else{
 // insert_query
 $insert_query="insert into `admin_table` (admin_name,admin_email,admin_password) 
 values ('$admin_name','$admin_email','$hash_admin_password')";
 $sql_execute=mysqli_query($con,$insert_query);

 echo "<script>alert('Admin Register successful')</script>";
 echo "<script>window.open('admin_login.php','_self')</script>";
    }
}
?>