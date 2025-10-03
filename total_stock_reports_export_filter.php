<?php

require_once('config/connection.php');


if(isset($_POST['filter_export']))

  {
    $productname=$_POST['productname'];
    $run=mysqli_query($con,"SELECT * FROM `products` WHERE `status`=1 AND `qty`>0 AND `pname`='$productname'");

    @header("Content-Disposition: attachment; filename=excel.csv");
                 
       $data='';


    while($row=mysqli_fetch_assoc($run)){
        $data.=$row['pname'].",";
        $data.=$row['size'].",";
        $data.=$row['color'].",";
        $data.=$row['rack'].",";
        $data.=$row['qty'].",";

        $data.=$row['sprice']*$row['size']*$row['qty']."\n";
  



    }
   echo $data;
  }

?>


