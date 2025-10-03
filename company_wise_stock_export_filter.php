<?php
     require_once('config/connection.php');

     $data='';
    

     if(isset($_POST['filter_export']))
     {
        @header("Content-Disposition: attachment; filename=excel.csv");
     
     

        $comp_name=$_POST['comp_name'];

        $run=mysqli_query($con,"SELECT * FROM products WHERE company_name='$comp_name' AND `status`=1 AND qty>0");


        while($row=mysqli_fetch_assoc($run))
        {
            $data.=$row['pname'].",";
            $data.=$row['size'].",";
            $data.=$row['color'].",";
            $data.=$row['rack'].",";
            $data.=$row['qty'].",";
            $data.=$row['pprice']*$row['qty']*$row['size']."\n";

        }
        echo $data;

     }
 

?>