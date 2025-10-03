<?php
 require_once('config/connection.php');

 if(!isset($_SESSION['id']))

 {

   header('Location:index.php');

 }

  if(isset($_POST['val2']))
  {
    $pcode=$_POST['val2'];
    $selc="SELECT rate FROM products WHERE pcode='$pcode'";
    $exec=mysqli_query($con,$selc);
    while($data=mysqli_fetch_assoc($exec))
    {?>
         <input name="rate" type="text" class="form-control table-content" value="1"> 


   <?php }

  }

?>