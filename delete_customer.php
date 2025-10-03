<?php


require_once('config/connection.php');


if(isset($_GET['id']))
{
     $sql = "UPDATE `customers` SET `status`=0 WHERE cid=".$_GET['id'];
     if(mysqli_query($con,$sql)){

        echo "

        <script>alert('Customer Deleted Successfully')</script>

        ";

    }else{

        echo "

        <script>alert('Fail to Delete Customer')</script>

        ";

    }
}


?>