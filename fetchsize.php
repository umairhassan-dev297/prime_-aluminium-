<?php
   session_start();

   require_once('config/connection.php');
 $product=$_POST['product'];
 $colorcode=$_POST['colorcode'];
 $sql2="SELECT size FROM products WHERE pname='$product' AND color='$colorcode' AND `status`=1";
 $query2=mysqli_query($con,$sql2);?>
  <option value="" selected disabled>Select color</option>
 <?php while($row2=mysqli_fetch_assoc($query2))
 {?>
 
  <option value="<?php echo $row2['size'];?>"><?php echo $row2['size'];?></option>

<?php }



?>