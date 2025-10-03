<?php


require_once('config/connection.php');


if(isset($_GET['id']))
{
     $sql = "UPDATE `company_payments` SET `status`=0 WHERE id=".$_GET['id'];
     if(mysqli_query($con,$sql)){

        echo "

        <script>alert('company_payments Deleted Successfully')</script>

        ";

    }else{

        echo "

        <script>alert('Fail to Delete company_payments')</script>

        ";

    }
}


?>