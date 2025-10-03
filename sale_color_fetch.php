<?php
require_once('config/connection.php');

     
        $val=$_POST['vals'];

        $select="SELECT DISTINCT `color` FROM `products` WHERE `pname`='$val'";
        $execute=mysqli_query($con,$select);?>
        <option value=""selected disabled>Select</option>

    <?php   while($ro=mysqli_fetch_assoc($execute)){
      ?>
      

      <option value="<?php echo $ro['color'];?>"><?php echo $ro['color'];?></option>
      <?php } ?>
       
    
   
