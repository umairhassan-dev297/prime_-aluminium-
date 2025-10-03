<?php
   session_start();

   require_once('config/connection.php');

   $pproduct=$_POST['pproduct'];
   $pcolor=$_POST['pcolor'];
   $psize=$_POST['psize'];
   $sql3="SELECT * FROM products WHERE pname='$pproduct' AND color='$pcolor' AND size='$psize' AND `status`=1";
   $query3=mysqli_query($con,$sql3);
   while($row3=mysqli_fetch_assoc($query3))
   {?>
     
               <input type="hidden" name="" id="fid" value="<?php echo $row3['pid'];?>">
               <input type="hidden" name="" id="fsprice" value="<?php echo $row3['pprice'];?>">
               <input type="hidden" name="" id="quty" value="<?php echo $row3['qty'];?>">
               <input type="hidden" id="frack" value="<?php echo $row3['rack'];?>">
 <?php  }


?>