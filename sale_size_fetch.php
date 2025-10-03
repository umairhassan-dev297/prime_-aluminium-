<?php
   session_start();

   require_once('config/connection.php');
 $pname=$_POST['pname'];
 $val2=$_POST['val2'];
 $sql2="SELECT size FROM products WHERE pname='$pname' AND color='$val2'";
 $query2=mysqli_query($con,$sql2);?>
  <option value="" selected disabled>Select color</option>
 <?php while($row2=mysqli_fetch_assoc($query2))
 {?>
 
  <option value="<?php echo $row2['size'];?>"><?php echo $row2['size'];?></option>

<?php }



?>