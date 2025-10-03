<?php
   require_once('config/connection.php');

   $data="";

   if(isset($_POST['filter_export']))
   {
    @header("Content-Disposition: attachment; filename=excel.csv");

      $date1=$_POST['date1'];
      $date2=$_POST['date2'];
      $invoice_no=$_POST['invoiceno'];

      $run=mysqli_query($con,"SELECT `pname`, `color`, `size`, `rack`, `qty`, `rate`, `age`, `discount`,
      `amount`, `invoice`, `date`,  `company_name` FROM `purchase` WHERE invoice='$invoice_no' AND `status`=1 AND `date` BETWEEN '$date1' AND '$date2' ");

      while($row=mysqli_fetch_assoc($run))
      {
         $data.=$row['invoice'].',';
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