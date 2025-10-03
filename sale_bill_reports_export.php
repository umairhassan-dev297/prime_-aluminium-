<?php

require_once('config/connection.php');

$run=mysqli_query($con,"SELECT * FROM `sale_details` WHERE `status`=1");

if(isset($_POST['export']))
  {
    @header("Content-Disposition: attachment; filename=excel.csv");
                 
       $data='';


    while($row=mysqli_fetch_assoc($run)){
        $data.=$row['invoice'].",";
        $data.=$row['customer_name'].",";
        $data.=$row['discount'].",";
        $data.=$row['others'].",";
        $data.=$row['amount'].",";
        $data.=$row['date']."\n";
  



    }
   echo $data;
  }

?>


