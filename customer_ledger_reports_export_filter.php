<?php
   require_once('config/connection.php');

   $data="";

   if(isset($_POST['filter_export']))
   {
    @header("Content-Disposition: attachment; filename=excel.csv");


    $customer_id=$_POST['customer_id'];
    $date1=$_POST['date1'];
    $date2=$_POST['date2'];

    $run=mysqli_query($con,"SELECT * FROM customer_payments WHERE `status`=1 AND `cid`='$customer_id' AND `date` BETWEEN '$date1' AND '$date2'");



 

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