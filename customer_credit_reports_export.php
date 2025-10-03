<?php
  require_once('config/connection.php');

  $run=mysqli_query($con,"SELECT * FROM `customers` WHERE `status`=1");

  if(isset($_POST['export']))
  {
    @header("Content-Disposition: attachment; filename=excel.csv");

    $data='';
    while($row=mysqli_fetch_assoc($run))
    {
        $data.=$row['cname'].",";
        $data.=$row['ccity'].",";
        $data.=$row['balance']."\n";
    }
    echo $data;

  }


?>