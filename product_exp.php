

<?php 
 require_once('config/connection.php');



$export="SELECT * FROM `products`";
$run_export=mysqli_query($con,$export);
  if(isset($_POST['exp_btn']))
  {
    @header("Content-Disposition: attachment; filename=excel.csv");
                 
      


        while($row=mysqli_fetch_assoc($run_export)){
        $data.=$row['pname'].",";
        $data.=$row['color'].",";
        $data.=$row['size'].",";
        $data.=$row['pprice'].",";
        $data.=$row['sprice']."\n";
      


    }
 
   echo $data;
  }

?>
