<?php
session_start();

require_once('config/connection.php');

 if(isset($_POST['product_name']))
 {
    $pname=$_POST['product_name'];

    $sql="SELECT DISTINCT color FROM `products` WHERE pname='$pname' AND  `status`=1";
    $query=mysqli_query($con,$sql);?>
 
      <option value="" selected disabled>Select color</option>
      <?php 
        while($row=mysqli_fetch_assoc($query))
         {?>
        
          <option value="<?php echo $row['color']; ?>"><?php echo $row['color']; ?></option>
      
      
        










<?php  }
 }

?>