<?php
 require_once('config/connection.php');


 $data="";
  if(isset($_POST['export']))
  {
    $invoice_no=$_POST['invoice_no'];
        
    $run=mysqli_query($con,"SELECT `pname`, `color`, `size`, `rack`, `qty`, `rate`, `age`, `discount`,
    `amount`, `invoice`, `date`,  `company_name` FROM `purchase` WHERE invoice='$invoice_no' AND `status`=1");

    @header("Content-Disposition: attachment; filename=excel.csv");

    while($row=mysqli_fetch_assoc($run))
    {
        
        $data.=$row['invoice'].',';
        $data.=$row['pname'].',';
        $data.=$row['company_name'].',';
        $data.=$row['color'].',';
        $data.=$row['size'].',';  
        $data.=$row['rack'].',';  
        $data.=$row['rate'].',';
        $data.=$row['age'].',';
        $data.=$row['discount'].',';
        $data.=$row['amount'].',';
        $data.=$row['date']."\n";
      }
      echo $data;

  }




?>