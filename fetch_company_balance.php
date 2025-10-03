<?php
   session_start();

   require_once('config/connection.php');




  $cname=$_POST['companyname'];
   $select=mysqli_query($con,"SELECT advance FROM companies WHERE cname='$cname'");
   $fetch=mysqli_fetch_assoc($select); ?>
   <input type="hidden" id="advances" value="<?php echo $fetch['advance']; ?>">



