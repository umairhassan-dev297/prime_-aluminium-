<?php
 session_start();


  require_once('config/connection.php');
  $customer=$_GET['name'];
  $query_hold= mysqli_query($con,"SELECT * FROM hold WHERE cusname='$customer'");
  while($row=mysqli_fetch_assoc($query_hold))
  {
    $pname=$row['product'];
    $color=$row['color'];
    $size=$row['size'];
    $rack=$row['rack'];
    $id=$row['pid'];
    $qty=$row['qty'];
    $rate=$row['rate'];
    $feets=$row['feet'];
    $prstg=$row['prstg'];
    $discount=$row['discount'];
    $amount=$row['amount'];
    $company_name=$row['comname'];
    $date=$row['date'];
    $company_id=$row['comid'];
    $cus_id=$row['cusid'];
    $cus_name=$row['cusname'];
    $invoice=$row['invoice'];

    

    
    $_SESSION['cart'][]=array(
        "pname"=>$pname,
        "color"=>$color,
        "size"=>$size,
        "pid"=>$id,
        "rack"=>$rack,
        "qty"=>$qty,
        "rate"=>$rate,
        "feets"=>$feets,
        "prstg"=>$prstg,
        "discount"=>$discount,
        "amount"=>$amount,
        "company_names"=>$company_name,
        "date"=>$date,
        "com_id"=>$company_id,
        "cus_id"=>$cus_id,
        "cus_name"=>$cus_name,
        "invoice"=>$invoice

      ); 
      
  }
    if(mysqli_query($con,"DELETE  FROM hold WHERE cusname='$customer'"))
    {
        header('location:salesEntry.php');
    }

  

?>