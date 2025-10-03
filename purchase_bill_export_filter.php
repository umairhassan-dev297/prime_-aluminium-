<?php

require_once('config/connection.php');


if(isset($_POST['filter_export']))
  {
    $date1=$_POST['date1'];
    $date2=$_POST['date2'];


    $run=mysqli_query($con,"SELECT * FROM `purchase_details` WHERE `status`=1 AND `date` BETWEEN '$date1' AND '$date2'");

    @header("Content-Disposition: attachment; filename=excel.csv");
                 
       $data='';


    while($row=mysqli_fetch_assoc($run)){
        $data.=$row['invoice_no'].",";
        $data.=$row['discount'].",";
        $data.=$row['others'].",";
        $data.=$row['total_amount'].",";
        $data.=$row['date']."\n";
  



    }
   echo $data;
  }

?>


