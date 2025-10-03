<?php


require_once('config/connection.php');


if(isset($_GET['id']))
{
     $sql = "UPDATE  `sales_entry` SET `status`=0 WHERE id=".$_GET['id'];
     if(mysqli_query($con,$sql)){

        echo "

        <script>alert('Sales Record Deleted Successfully')</script>

        ";

    }else{

        echo "

        <script>alert('Fail to Delete Sales Record')</script>

        ";

    }
}


?>