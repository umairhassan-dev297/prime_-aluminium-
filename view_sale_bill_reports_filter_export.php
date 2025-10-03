<?php
  require_once('config/connection.php');

  $data="";

  if(isset($_POST['filter_export']))
  {
    @header("Content-Disposition: attachment; filename=excel.csv");

    $invoiceno=$_POST['invoiceno'];
    $date1=$_POST['date1'];
    $date2=$_POST['date2'];
    $run=mysqli_query($con,"SELECT `invoice`,`pname`, `color`, `size`, `rack`, `qty`,  `rate`, `age`, `discount`, `amount`, 
    `date`, `cus_name` FROM `sales` WHERE `invoice`='$invoiceno' AND `status`=1  AND `date` BETWEEN '$date1' AND '$date2'");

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