<?php
  session_start();
   $pcode=$_GET['pid'];
  foreach($_SESSION['cart'] as $k=>$items)
  {
    if($items['pid'] == $pcode)
    {
        unset($_SESSION['cart'][$k]);
        header('location:salesEntry.php');
        exit();
    }
   
  }
?>