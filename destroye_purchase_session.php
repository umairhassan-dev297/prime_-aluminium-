<?php
session_start();
if(isset($_SESSION['carts']))
{
    unset($_SESSION['carts']);
    header('location:purchaseEntry.php');
}

header('location:purchaseEntry.php');
?>