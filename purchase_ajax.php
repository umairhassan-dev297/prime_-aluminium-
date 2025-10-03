<?php

   session_start();

   require_once('config/connection.php');

   if(!isset($_SESSION['id']))

   {

     header('Location:index.php');

   }

$id=$_POST['id'];

$sql="SELECT `cid` FROM `companies` WHERE `id` ='$id'";

$run=mysqli_query($con,$sql);

while($row=mysqli_fetch_assoc($run))

{?>

   <label for="serial" class="form-label">Serial:</label>

                  <input type="number" name="" class="form-control  custom-input" value="<?php echo $row['cid'];?>">

                  <label for="quantity" class="form-label">Quantity available:</label>

                  <input type="number" class="form-control  custom-input" id="quantity"> 

                  <label for="customerId" class="form-label">Company ID:</label>

                  <input type="number" class="form-control  custom-input" id="customerId" value="<?php echo $row['cid'];?>">



<?php }



?>