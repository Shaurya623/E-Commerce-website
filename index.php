<!--connect file-->
<?php
include('includes/connect.php');
include('functions/common_function.php');
session_start();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E Commerce website</title>
     <!--bootstrupt css link-->
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">

    <!--font awesome link-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!--CSS file -->
   <link rel="stylesheet" href="style.css">
<!--hide horizontal scroll bar-->
   <style>
        body{
            overflow-x:hidden;
        }

        </style>

    </head>
<body>

    <!--Navbar-->
    <div class="container-fluid p-0">
        <!--first child-->
        <nav class="navbar navbar-expand-lg navbar-light bg-info">
  <img src="./img/mylogo3.png" alt="" class="mylogo3">
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item active">
        <a class="nav-link" href="index.php">Home <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="display_all.php">Products</a>
      </li>

      <?php
if(isset($_SESSION['username'])){
echo "<li class='nav-item'>
<a class='nav-link' href='./users_area/profile.php'>My Account</a>
</li>";
}else{
  echo "<li class='nav-item'>
<a class='nav-link' href='./users_area/user_registration.php'>Register</a>
</li>";
}
?>
    
      <li class="nav-item">
        <a class="nav-link" href="contact.php">Contact</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="cart.php"><!--Cart icon--> <i class="fa-solid fa-cart-shopping"> </i> <sup> 
          <?php cart_item(); ?> </sup> </a>
      </li>
      
      <li class="nav-item">
        <a class="nav-link" href="#">Total Price: <?php total_cart_price(); ?>/- </a>
      </li>
    </ul>


    <form class="form-inline my-2 my-lg-0" action="search_product.php" method="get">
      <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search" name="search_data">
    <input type="submit" value="Search" class="btn btn-outline-light" name="search_data_product">
    </form>
    </div>
  </div>
  </nav>


  <!-- calling cart function -->
  <?php
  cart();
  ?>

<!-- Second child -->
<nav class="navbar navbar-expand-lg navbar-dark bg-secondary ">
<ul class="navbar-nav me-auto">

<!-- welcome session -->
      <?php
if(!isset($_SESSION['username'])){
  echo "<li class='nav-item'>
  <a class='nav-link' href='#'>Welcome Guest</a>
</li>";
}else{
  echo "<li class='nav-item'>
  <a class='nav-link' href='#'>Welcome ".$_SESSION['username']."</a>
</li>";
}
      ?>

<!-- login/logout session -->
      <?php
if(!isset($_SESSION['username'])){
  echo "<li class='nav-item'>
  <a class='nav-link' href='./users_area/user_login.php'>Login</a>
</li>";
}else{
  echo "<li class='nav-item'>
  <a class='nav-link' href='./users_area/logout.php'>Logout</a>
</li>";
}

// Admin Login(Admin page link)

echo "<li class='nav-item'>
<a class='ml-5 nav-link' href='./Admin_area/admin_login.php'>Admin Pannel</a>
</li>";

      ?>

</ul>
   </nav>

   <!--third child-->
   <div class="bg-light">
   <h3 class="text-center">My Store</h3> 
   <p class="text-center">Communication is at the heart of e-commerce and community</p>
   </div>


<!-- Fourth child -->
<div class="row px-1">
  <div class="col-md-10">
    <!-- Products -->
      <div class="row">
        <!-- fetching products -->
        <?php
        // calling function
        getproducts();

        get_unique_categories();

        get_unique_brands();

      //  $ip = getIPAddress();  
     //  echo 'User Real IP Address - '.$ip; 
        ?>


    <!--add static card-->

      <!--  <div class="col-md-4 mb-3">
        <div class="card">
                    <img src="./imgproducts/Nike shoes.jpg" class="card-img-top" alt="...">
                      <div class="card-body">
                        <h5 class="card-title">Card title</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                        <a href="#" class="btn btn-info">Add to cart</a>
                        <a href="#" class="btn btn-secondary">View more</a>
                    </div>
                    </div>
                 </div>       -->

<!-- row end div -->
</div>
<!-- col end div -->
 </div>

  <div class="col-md-2 bg-secondary p-0">

    <!--brands to be displayes -->
    <ul class="navbar-nav me-auto text-center">
      <li class="nav-item bg-info">
      <a href="#" class="nav-link text-light"><h4>Delivery Brands</h4></a>
</li>

<?php
getbrands();
?>

 </ul>


<!--Categories to be displayes -->
<ul class="navbar-nav me-auto text-center">
      <li class="nav-item bg-info">
      <a href="#" class="nav-link text-light"><h4>Categories</h4></a>
</li>

<?php
 getcategories();
?>

</ul>
</div> 
</div>

<!-- last child (include footer) -->
<?php include('./includes/footer.php');
?>
    </div>
   
    <!--bootstrap js link-->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" 
    integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" 
  integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous">
</script>



</body>
</html>