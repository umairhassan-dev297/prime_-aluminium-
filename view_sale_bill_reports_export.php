<?php
  require_once('config/connection.php');

  $data="";

  if(isset($_POST['export']))
  {
    @header("Content-Disposition: attachment; filename=excel.csv");

    $invoice_no=$_POST['invoice_no'];
    $run=mysqli_query($con,"SELECT `invoice`,`pname`, `color`, `size`, `rack`, `qty`,  `rate`, `age`, `discount`, `amount`, 
    `date`, `cus_name` FROM `sales` WHERE `invoice`='$invoice_no' AND `status`=1");

     while($row=mysqli_fetch_assoc($run))
     {
        $data.=$row['invoice'].',';
        $data.=$row['cus_name'].',';
        $data.=$row['pname'].',';
      
        $data.=$row['color'].',';
        $data.=$row['size'].',';  
        $data.=$row['rack'].',';  
        $data.=$row['qty'].',';  
        $data.=$row['rate'].',';
        $data.=$row['age'].',';
        $data.=$row['discount'].',';
        $data.=$row['amount'].',';
        $data.=$row['date']."\n";
      }
      echo $data;
     }

    
  

?>