<?php

require_once('config/connection.php');

if(!isset($_SESSION['id']))

{

  header('Location:index.php');

}
     $company_code=$_POST['company_code'];
    
     $sql="SELECT cname,advance FROM `companies` WHERE cid='$company_code'";
     $run=mysqli_query($con,$sql);
   
     while($row=mysqli_fetch_assoc($run))
     { ?>
 
      <input type="hidden" name="" id="val10" value="<?php echo $row['cname'] ?>">
      <input type="hidden" name="" id="val11" value="<?php echo $row['advance'] ?>">


     <?php }
?>