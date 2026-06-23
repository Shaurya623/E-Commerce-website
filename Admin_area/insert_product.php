<?php
include('../includes/connect.php');
if(isset($_POST['insert_product'])){

  $product_title=$_POST['product_title'];
  $description=$_POST['description'];
  $product_keyword=$_POST['product_keyword'];
  $product_categories=$_POST['product_categories'];
  $product_brands=$_POST['product_brands'];
  $product_price=$_POST['product_price'];
  $product_status='true';


  //accessing images
  $product_image1=$_FILES['product_image1']['name'];
  $product_image2=$_FILES['product_image2']['name'];
  $product_image3=$_FILES['product_image3']['name'];
 

  //accesing image tmp name
  $temp_image1=$_FILES['product_image1']['tmp_name'];
  $temp_image2=$_FILES['product_image2']['tmp_name'];
  $temp_image3=$_FILES['product_image3']['tmp_name'];


  //cheking empty condition
  if($product_title=='' or  $description=='' or $product_keyword=='' or $product_categories=='' 
  or $product_brands=='' or $product_price=='' or $product_image1=='' or $product_image2=='' 
  or $product_image3==''){
    echo "<script>alert('Please fill all the available fields')</script>";
    exit();
  }else{
    move_uploaded_file($temp_image1,"./product_images/$product_image1");
    move_uploaded_file($temp_image2,"./product_images/$product_image2");
    move_uploaded_file($temp_image3,"./product_images/$product_image3");

    // insert query
    $insert_products="insert into `products` (product_title,product_description,
    product_keywords,category_id,brand_id,product_image1,product_image2,product_image3,
    product_price,date,status) values ('$product_title','$description',' $product_keyword',
    '$product_categories','$product_brands','$product_image1','$product_image2','$product_image3','$product_price',NOW(),'$product_status')";
    $result_query=mysqli_query($con,$insert_products);
    if($result_query){
      echo "<script>alert('Successfully inserted the products')</script>";

    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Producs-Admin dashboard</title>

    <!-- bootstrap css link-->
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">

    <!-- font awesome link -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!--css file-->
<link rel="stylesheet" href="../style.css">
</head>

<body class="bg-light">

<!-- back button  -->

<div class="form-outline mt-4 w-50 m-auto col-xl-5">
  <a class="btn btn-info mt-4 px-3" href="index.php">Back <span class="sr-only">(current)</span></a>
  </div>


<div class="container mt-3">
  <h1 class="text-center">Insert Products</h1>

    <!-- form -->
  <form action="" method="post" enctype="multipart/form-data">

    <!-- title -->
   <div class="form-outline mb-4 w-50 m-auto">
   <label for="product_title" class="form-label">Product title</label>
   <input type="text" name="product_title" id="product_title" class="form-control mb-3" placeholder="Enter product title" autocomplete="off" required="required">
  </div>


    <!-- description -->
    <div class="form-outline mb-4 w-50 m-auto">
   <label for="description" class="form-label">Product description</label>
   <input type="text" name="description" id="description" class="form-control mb-3" placeholder="Enter product description" autocomplete="off" required="required">
  </div>

  <!-- product keyword -->
  <div class="form-outline mb-4 w-50 m-auto">
   <label for="product_keyword" class="form-label">Product Keywords</label>
   <input type="text" name="product_keyword" id="product_keyword" class="form-control mb-3" placeholder="Enter product keyword" autocomplete="off" required="required">
  </div>

  <!-- categories -->
  <div class="form-outline mb-4 w-50 m-auto ">
    <select name="product_categories" id="" class="form-control form-select mb-3">
    <option value="">Select a category</option>
    <?php
        $select_query="select * from `categories`";
        $result_query=mysqli_query($con,$select_query);
        while($row=mysqli_fetch_assoc($result_query)){
          $category_title=$row['Category_title'];
          $category_id=$row['Category_id'];
          echo "<option value='$category_id'>$category_title</option>";

        }
?>
    </select>
  </div>


  <!-- Brands -->
  <div class="form-outline mb-4 w-50 m-auto  ">
    <select name="product_brands" id="" class="form-control form-select mb-3">
    <option value="">Select a brands</option>
    <?php
        $select_query="select * from `brands`";
        $result_query=mysqli_query($con,$select_query);
        while($row=mysqli_fetch_assoc($result_query)){
          $Brand_title=$row['Brand_title'];
          $Brand_id=$row['Brand_id'];
          echo "<option value='$Brand_id'>$Brand_title</option>";

        }
?>
    </select>
  </div>

  
  <!-- Image 1 -->
  <div class="form-outline mb-4 w-50 m-auto">
   <label for="product_image1" class="form-label">Product image 1</label>
   <input type="file" name="product_image1" id="product_image1" class="form-control mb-3" required="required">
  </div>

  
  <!-- Image 2 -->
  <div class="form-outline mb-4 w-50 m-auto">
   <label for="product_image2" class="form-label ">Product image 2</label>
   <input type="file" name="product_image2" id="product_image2" class="form-control mb-3" required="required">
  </div>

  
  <!-- Image 3 -->
  <div class="form-outline mb-4 w-50 m-auto">
   <label for="product_image3" class="form-label ">Product image 3</label>
   <input type="file" name="product_image3" id="product_image3" class="form-control mb-3" required="required">
  </div>

  
  <!-- product price -->
  <div class="form-outline mb-4 w-50 m-auto">
   <label for="product_price" class="form-label">Product Price</label>
   <input type="text" name="product_price" id="product_price" class="form-control mb-3" placeholder="Enter product price" autocomplete="off" required="required">
  </div>

  <!-- product price -->
  <div class="form-outline mb-4 w-50 m-auto">
    <input type="submit" name="insert_product" class="btn btn-info mb-3 px-3" value="Insert Products">
  </div>

 


</form>
</div>
</body>
</html>