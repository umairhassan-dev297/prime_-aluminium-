<?php
require_once('config/connection.php');
$id=$_GET['id'];
mysqli_query($con,"UPDATE staffpayment SET `status`=0 WHERE id='$id'");


?>