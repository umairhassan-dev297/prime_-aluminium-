<?php

require_once('config/connection.php');

$run=mysqli_query($con,"SELECT * FROM `products` WHERE `status`=1 AND `qty`>0");

if(isset($_POST['export']))
  {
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


