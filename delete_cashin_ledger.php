<?php
  require_once('config/connection.php');
  $id=$_GET['id'];
  mysqli_query($con,"UPDATE cashin SET `status`=0 WHERE id='$id'");


?>