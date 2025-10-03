<?php
       session_start();
       require_once('config/connection.php');

       $username=$_POST['username'];
       $sql="SELECT cid,balance FROM customers WHERE cname='$username'";
       $run=mysqli_query($con,$sql);
       while($row=mysqli_fetch_assoc($run))     
       {?>
       <input type="hidden" id="cidd" value="<?php echo $row['cid'];?>">
       <input type="hidden" id="blc" value="<?php echo $row['balance'];?>">
           
      <?php }
?>