<?php
   session_start();

   require_once('config/connection.php');

   $val3=$_POST['val3'];

   $p_name=$_POST['p_name'];
   $p_color=$_POST['p_color'];
   $sql3="SELECT pid,sprice,qty,rack,company_name FROM products WHERE pname='$p_name' AND color='$p_color' AND size='$val3' AND qty>0";
   $query3=mysqli_query($con,$sql3);
   while($row3=mysqli_fetch_assoc($query3))
   {?>
     
               <input type="hidden" name="" id="fid" value="<?php echo $row3['pid'];?>">
               <input type="hidden" name="" id="fsprice" value="<?php echo $row3['sprice'];?>">
               <input type="hidden" name="" id="quty" value="<?php echo $row3['qty'];?>">
               <input type="hidden" name="" id="frack" value="<?php echo $row3['rack'];?>">
               <input type="hidden" name="" id="fcompany_name" value="<?php echo $row3['company_name'];?>">

 <?php

  $cname=$row3['company_name'];
   $select=mysqli_query($con,"SELECT advance FROM companies WHERE cname='$cname'");
   $fetch=mysqli_fetch_assoc($select); ?>
   <input type="hidden" id="advances" value="<?php echo $fetch['advance']; ?>">
  <?php }


?>