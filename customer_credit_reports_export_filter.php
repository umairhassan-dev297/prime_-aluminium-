<?php 
  require_once('config/connection.php');

  if(isset($_POST['filter_export']))
  {
     $cust_name=$_POST['cust_name'];
     $run=mysqli_query($con,"SELECT * FROM customers WHERE cname='$cust_name'");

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