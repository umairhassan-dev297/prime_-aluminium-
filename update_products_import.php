<?php
session_start();

require_once('config/connection.php');

if(!isset($_SESSION['id']))

{

  header('Location:index.php');

}

if(isset($_POST['updateimport']))
{
   $file=$_FILES['file']['tmp_name'];
   $file_open= fopen($file,"r");
   while(($csv=fgetcsv($file_open,1000,","))!== false) 
   {
    // print_r($csv);
      
 
      $pname=$csv[0];

      $color=$csv[1];
      $size=$csv[2];
      $pprice=$csv[3];
      $sprice=$csv[4];

     

      $ins="UPDATE products SET pprice='$pprice',
      sprice='$sprice' WHERE pname='$pname' AND color='$color' AND size='$size'";
        if(mysqli_query($con,$ins))
        {
            echo "<script>alert('Products Rate change Successfully')</script>";
            echo "<script>window.location.href='products.php'</script>";
           
        }else{
            echo "<script>alert('Fail Updated Products')</script>";
        }
   }
}

   


?>