<?php
 require_once('config/connection.php');
  
  $data='';
  if(isset($_POST['filter_export']))
  {
    $comp_name=$_POST['comp_name'];
    $run=mysqli_query($con,"SELECT * FROM companies WHERE cname ='$comp_name' AND `status`=1");

    @header("Content-Disposition: attachment; filename=excel.csv");

    while($row=mysqli_fetch_assoc($run))
    {
        $data.=$row['cname'].",";
        $data.=$row['ccity'].",";
        $data.=$row['advance']."\n";

    }
     echo $data;
  }


?>