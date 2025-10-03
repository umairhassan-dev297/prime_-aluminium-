<?php
session_start();
if(isset($_SESSION['cart']))
{
    unset($_SESSION['cart']);
    header('location:salesEntry.php');
}

header('location:salesEntry.php');
?>