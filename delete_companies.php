<?php


require_once('config/connection.php');


if(isset($_GET['id']))
{
     $sql = "UPDATE  `companies` SET `status`=0 WHERE cid=".$_GET['id'];
     if(mysqli_query($con,$sql)){

        echo "

        <script>alert('Company Deleted Successfully')</script>

        ";

    }else{

        echo "

        <script>alert('Fail to Delete Company')</script>

        ";

    }
}


?>