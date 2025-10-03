<?php


require_once('config/connection.php');


if(isset($_GET['id']))
{
     $sql = "UPDATE `customer_payments` SET `status`=0 WHERE id=".$_GET['id'];
     if(mysqli_query($con,$sql)){

        echo "

        <script>alert('customer_payments Deleted Successfully')</script>

        ";

    }else{

        echo "

        <script>alert('Fail to Delete customer_payments')</script>

        ";

    }
}


?>