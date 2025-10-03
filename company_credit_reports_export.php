<?php
    require_once('config/connection.php');
    $run=mysqli_query($con,"SELECT * FROM companies WHERE `status`=1");
    $data='';

    if(isset($_POST['export']))
    {
        @header("Content-Disposition: attachment; filename=excel.csv");

        while($row=mysqli_fetch_assoc($run))
        {
             $data.=$row['cname'].",";
             $data.=$row['ccity'].",";
             $data.=$row['advance']."\n";
        }
        echo $data;

    }


?>