<?php
if(isset($_GET['edit_brands'])){
    $edit_brands=$_GET['edit_brands'];
    
    $get_brands="Select * from `brands` where Brand_id=$edit_brands";
    $result=mysqli_query($con,$get_brands);
    $row=mysqli_fetch_assoc($result);
    $Brand_title=$row['Brand_title'];
    
}

if(isset($_POST['edit_brands'])){
    $Brand_title=$_POST['Brand_title'];

    $update_query="update `brands` set Brand_title='$Brand_title' where Brand_id=$edit_brands";
    $result_brand=mysqli_query($con,$update_query);
    if($result_brand){
        echo "<script>alert('Brand is been updated successfully') </script>";
        echo "<script>window.open('./index.php?view_brands','_self')</script>";
    }
}

?>

<div class="container mt-3">
    <h1 class="text-center">Edit Brand</h1>
    <form action="" method="post" class="text-center">
        <div class="form-outline mb-4 w-50 m-auto">
            <label for="Brand_title" class="form-label">Brand Title</label>
            <input type="text" name="Brand_title" id="Brand_title" class="form-control" required="required" value='<?php echo $Brand_title;?>'>
        </div>
        <input type="submit" value="Update Brand" class="btn btn-info px-3 mt-4 mb-3" name="edit_brands">
    </form>
</div>