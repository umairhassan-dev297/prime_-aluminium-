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
  //  while(($csv=fgetcsv($file_open,1000,","))!== false) 
  //  {
  //   // print_r($csv);
      
  //     $id=$csv[0];
  //     $name=$csv[1];
  //     $balance=$csv[2];
  //    $check= mysqli_query($con,"SELECT id FROM company_payments_details WHERE 	company_id='$id'");
  //    if(mysqli_num_rows($check)>0)
  //    {

  //      mysqli_query($con,"UPDATE company_payments_details SET total_balance=total_balance+$balance WHERE company_id='$id'");
  //    }else{
  //     mysqli_query($con,"INSERT INTO `company_payments_details`(`company_id`, `company_name`, `total_balance`)
  //      VALUES ('$id','$name','$balance')");
  //    } 
   
   
    
     

      
  //  }









   while(($csv=fgetcsv($file_open,1000,","))!== false) 
   {
    // print_r($csv);
      
      $pname=$csv[0];
      $pcolor=$csv[1];

      
      $psize=$csv[2];
      $pprice=$csv[3];
      $price=$csv[4];
   
   
    
     

      $ins="INSERT INTO `products`(`pname`, `color`, `size`,`pprice`, `sprice`,`date`,`feet`)

      VALUES ('$pname','$pcolor','$psize','$pprice','$price','$date','$psize')";
        if(mysqli_query($con,$ins))
        {
            echo "<script>alert('Product Added Successfully')</script>";
            echo "

            <script>window.location.href='addNewProduct.php'</script>
       
            ";
        }else{
            echo "fail to Add Product";
        }
   }
}

   


?>