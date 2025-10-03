<?php


require_once('config/connection.php');


if(isset($_GET['id']))
{
     $sql = "UPDATE  products SET `status`=0  WHERE pid=".$_GET['id'];
     if(mysqli_query($con,$sql)){

        echo "

        <script>alert('Product Deleted Successfully')</script>

        ";

    }else{

        echo "

        <script>alert('Fail to Delete Product')</script>

        ";

    }
}


?>