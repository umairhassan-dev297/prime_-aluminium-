<?php
 require_once('config/connection.php');

 $data="";

  if(isset($_POST['export']))
  {
    @header("Content-Disposition: attachment; filename=excel.csv");
 $compid=$_POST['compid'];
    $run=mysqli_query($con,"SELECT * FROM company_payments WHERE `status`=1 AND cid='$compid'");
    while($row=mysqli_fetch_assoc($run))
    {
      $data.=$row['name'].',';
      $data.=$row['balance'].',';
      $data.=$row['newpayment'].',';
      $data.=$row['newbalance'].',';
      $data.=$row['desctiption'].',';
      $data.=$row['date']."\n";
      

       
    }
  
     echo $data;
   

  }



?>