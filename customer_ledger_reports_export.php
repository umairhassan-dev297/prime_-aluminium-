<?php
   require_once('config/connection.php');

   $data="";

   if(isset($_POST['export']))
   {
    @header("Content-Disposition: attachment; filename=excel.csv");


    $cid=$_POST['customer_id'];
    $run=mysqli_query($con,"SELECT * FROM customer_payments WHERE `status`=1 AND cid='$cid'");


    while($row=mysqli_fetch_assoc($run))
    {
        $data.=$row['name'].',';
        $data.=$row['oldbalance'].',';
        $data.=$row['payments'].',';
        $data.=$row['description'].',';
        $data.=$row['date']."\n";
      }
       echo $data;

   }




?>