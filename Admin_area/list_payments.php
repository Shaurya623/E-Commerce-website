<h3 class="text-center text-success">All Payments</h3>
<table class="table table-bordered mt-5">
<thead class="bg-info">

<?php
 $total_ammount=0;
$get_payments="Select * from `user_payments`";
$result=mysqli_query($con,$get_payments);
$row_count=mysqli_num_rows($result);


if($row_count==0){
    echo "<h2 class='text-danger text-center mt-5'>No Payments Recieved Yet</h2>";
}else{
    echo "<tr class='text-center'>
<th>Sl no</th>
<th>Invoice Number</th>
<th>Ammount</th>
<th>Payment Mode</th>
<th>Order Date</th>
<th>Delete</th>
</tr>
</thead>

<tbody class='bg-secondary text-light text-center'>";
    $number=0;
    while($row_data=mysqli_fetch_assoc($result)){
        $order_id=$row_data['order_id'];
        $payment_id=$row_data['payment_id'];
        $ammount=$row_data['ammount'];
        $invoice_number=$row_data['invoice_number'];
        $payment_mode=$row_data['payment_mode'];
        $date=$row_data['date'];
        $number++;

        $total_ammount+=$ammount;
       
        ?>
        <tr>
        <td><?php echo $number; ?></td>
        <td><?php echo $invoice_number; ?></td>
        <td><?php echo $ammount; ?></td>
        <td><?php echo $payment_mode; ?></td>
        <td><?php echo $date; ?></td>
        
        <td><a href='index.php?delete_payments=<?php echo $order_id?>' class='text-light'><i class='fa-solid fa-trash'></i></a></td>   
    </tr>
    <?php
    }
}
?>
   
</tbody>
</table>

<!-- Total Ammount Print -->
<?php
 
 echo "<h4 class='px-2 mt-4 mb-4'>Total Ammount:<strong class='text-info'> $total_ammount/-</strong></h4>";
      
?>