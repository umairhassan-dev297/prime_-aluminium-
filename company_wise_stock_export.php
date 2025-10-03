<?php 
 require_once('config/connection.php');

 $run=mysqli_query($con,"SELECT * FROM products WHERE `status`=1 AND qty>0");
  
 $data='';

 if(isset($_POST['export']))
 {
    @header("Content-Disposition: attachment; filename=excel.csv");

    while($row=mysqli_fetch_assoc($run))
    {
        $data.=$row['pname'].",";
        $data.=$row['size'].",";
        $data.=$row['color'].",";
        $data.=$row['rack'].",";
        $data.=$row['qty'].",";
        $data.=$row['pprice']*$row['size']*$row['qty']."\n";

    }
  echo $data;

 }


?>