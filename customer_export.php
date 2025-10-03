<?php
    require_once('config/connection.php');
    $run=mysqli_query($con,"SELECT * FROM customers WHERE `status`=1");
    $data='';

    if(isset($_POST['exp']))
    {
        @header("Content-Disposition: attachment; filename=excel.csv");

        while($row=mysqli_fetch_assoc($run))
        {
            $data.=$row['cid'].",";
             $data.=$row['cname'].",";
             $data.=$row['ccity'].",";
             $data.=$row['balance']."\n";
        }
        echo $data;

    }


?>