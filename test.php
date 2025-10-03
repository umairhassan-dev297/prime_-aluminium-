<?php
 require_once('config/connection.php');
  $sqlcode="SELECT pcode FROM `purchase_entry`";
  $runcode=mysqli_query($con,$sqlcode);
  while($rowcode=mysqli_fetch_assoc($runcode))
  {
    
    print_r($rowcode);
  }



  $sqlcode="SELECT pcode FROM `purchase_entry`";
  $runcode=mysqli_query($con,$sqlcode);
  while($rowcode=mysqli_fetch_assoc($runcode))
  {
    // print_r($rowcode);
      $code=$rowcode['pcode'];
    if($bproductid != $code)
    {
        $inst="INSERT INTO `purchase_entry`(`pcode`, `pname`, `companyname`, `color`, `size`, `rack`, `qty`) 
        VALUES ('$bproductid','$bpname','$bcname','$bcolor','$bsize','$brack','$bqty')";
       mysqli_query($con,$inst);
     
   
      
    }else{
        $updcode="UPDATE `purchase_entry` SET qty=qty+$bqty WHERE pcode='$bproductid'";
        mysqli_query($con,$updcode);
     
      
      
    }
  }
?>