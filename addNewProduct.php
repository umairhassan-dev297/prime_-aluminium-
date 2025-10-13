<?php

 session_start();

 require_once('config/connection.php');
 $iderrors="";

 if(!isset($_SESSION['id']))

 {

   header('Location:index.php');

 }

 $sqlfetch="SELECT `pid` FROM products ORDER BY `pid` DESC LIMIT 1";
 $runn=mysqli_query($con,$sqlfetch);

  
$codeerror  =$nameerror=$colorerror=$sizeerror=$priceerror=$feeterror=$spriceerror=$ppriceerror= "";  


if(isset($_POST['btn']))

  {
  

    // if ($_SERVER["REQUEST_METHOD"] == "POST") 
    //   {
       
      // }
     
     $pid=$_POST['pid'];

    //  echo "

    //  <script>alert('$pid')</script>

    //  ";

    $pname=$_POST['pname'];

    $pcolor=$_POST['pcolor'];

    $psize=$_POST['psize'];
    $pprice=$_POST['pprice'];

 

    $price=$_POST['price'];
   

     $date=date('Y-m-d');
    if(empty($pname)){
      $nameerror="Enter Product Name";

     }elseif(empty($pcolor)){
      $colorerror="Enter Product Color";
     }elseif(empty($psize)){
      $sizeerror="Enter Product Size";
     }
    
    //  elseif($pid==$row_id){
    //   $iderrors='<div class="alert alert-danger alert-dismissible fade show" role="alert">
    //   <strong>Error!</strong> Product Code you Entered  Already Exist
    //   <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    // </div>';

    //  }
     else{

      $slc="SELECT pname,size,color FROM  products WHERE pname='$pname' AND size='$psize' AND color='$pcolor' AND  `status`=1";
      $execute=mysqli_query($con,$slc);
    
      if($data=mysqli_num_rows($execute)>0)
      {
        
        echo '<script>alert("Product already Exist")</script>';
      }else{
        
    $ins="INSERT INTO `products`(`pname`, `color`, `size`,`pprice`, `sprice`,`date`,`feet`)

    VALUES ('$pname','$pcolor','$psize','$pprice','$price','$date','$psize')";

    if(mysqli_query($con,$ins))

    {
     



     echo "

     <script>alert('Product Added Successfuly')</script>

     ";
     echo "

     <script>window.location.href='addNewProduct.php'</script>

     ";
       
      

     

   

   //  exit();

    }else{

     echo "

     <script>alert('Fail to Add Product')</script>

     ";



    }

      }
      // while($row=mysqli_fetch_assoc($execute))
      // {
      //  $row_id=$row['pid'];
      // }

     
    




   

  }

  }



?>





<!doctype html>

<html lang="en" class="light-theme">


<?php require_once('header.php');?>




<body>

  <!--start wrapper-->

  <div class="wrapper">

    <!--start top header-->

    <?php 

         include('sidebar/sidebar.php');





     ?>

      <div class="site-main-design full-show">

        <div class="input-group mb-4 mt-2"> <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>

          <!-- <input type="text" class="form-control rounded-0 border-0" placeholder="Search For Client"> -->
           <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>

        <div class="row">

          <div class="col-lg-12">

            <!-- Row-1 -->

            <div class="row d-flex justify-content-between">

              <div class="formWrapper p-2">

                <div class="formdetails">

                  <h3 class="heading text-center">Add New Product </h3>
                   
                   
                  <div class="mt-2 mb-2"><?php echo $iderrors;?></div>
     <div class="width-50">
       <div class="container mt-3 mb-3">
           <form action="products_import.php" method="POST" class="row g-3" enctype="multipart/form-data">
            <div class="col-6">
              <label for="" class="form-lable text-light">Import Through Excel</label>
              <input type="file" name="file" class="form-control" id="">

            </div>
            <div style="margin-top: 2.2rem;" class="col-2 ">
            <input type="submit" name="updateimport" value="Insert Data" class=" btn btn form-btn">

            </div>
  
        

           </form>
        </div>

  <form method="POST">
    <div class="row d-flex">
      <div class="mt-1 col-6">
        <label for="productId" class="form-label text-light ps-1">Product ID/Code:</label>
        <?php 
                          if(mysqli_num_rows($runn)<1)
                          {?>
          <input type="text" readonly class="form-control" value="1" id="companyserial" name="pid" />
          <?php }else{
                        while($data=mysqli_fetch_assoc($runn))
                        {
                          
                         $pidno= $data['pid']+1;

                          ?>
            <input type="text" readonly class="form-control" value="<?php echo $pidno;?>" id="companyserial" name="pid" />
            <?php } }
                      ?>
              <!-- <span class="error"><?php echo $codeerror; ?></span> --></div>
      <div class="mt-1 col-6">
        <label for="companyId" class="form-label text-light ps-1 ">Product Name:</label>
        <input type="text" class="form-control" id="companyname" name="pname" /> <span class="error"><?php echo $nameerror; ?></span></div>
      <div class="mt-1 col-6">
        <label for="companyName" class="form-label text-light ps-1 mt-3">Color:</label>
        <input list="pcolors" autocomplete="off" class="form-control" name="pcolor" id="pcolor">
        <datalist id="pcolors">
          <option value="Shampain">Shampain</option>
          <option value="white">white</option>
          <option value="Ral">Ral</option>
          <option value="wood">wood</option>
          <option value="Black">Black</option>
          <option value="gray">gray</option>
          <option value="Brown">Brown</option>
        </datalist> <span class="error"><?php echo $colorerror; ?></span> </div>
      <div class="mt-1 col-6">
        <label for="companyName" class="form-label text-light ps-1 mt-3">Size/Feets:</label>
        <input list="sizes" autocomplete="off" class="form-control" name="psize" id="psize">
        <datalist id="sizes">
          <?php
                            for($i=1;$i<=21;$i++)
                            {?>
            <option value="<?php echo $i ?>">
              <?php echo $i ?>
            </option>
            <?php }

                            ?>
        </datalist> <span class="error"><?php echo $sizeerror; ?></span></div>
        <div class="mt-1 col-6">
        <label for="companyName" class="form-label text-light ps-1">Purchase Price:</label>
        <input type="text" class="form-control" id="pprice" name="pprice" /> </div>
      <div class="mt-1 col-6">
        <label for="companyName" class="form-label text-light ps-1">Sale Price:</label>
        <input type="text" class="form-control" id="price" name="price" /> <span class="error"><?php echo $priceerror; ?></span> </div>
        
      <div class="text-center mt-3">
        <button type="submit" class="btn btn form-btn" id="btn" name="btn"> Add Product </button>
      </div>
    </div>
  </form>

</div>
                </div>

              </div>

            </div>

          </div>

        </div>

      </div>

    </main>



    <div class="overlay nav-toggle-icon"></div>

    <!--end overlay-->

    <!--Start Back To Top Button--><a href="javaScript:;" class="back-to-top"><i class='bi bi-arrow-up'></i></a>

    <!--End Back To Top Button-->

  </div>

  <!--end wrapper-->

  <div id="preloader">

    <div class="lds-facebook">

      <div></div>

      <div></div>

      <div></div>

    </div>

  </div>

  <?php include('footer.php');?>

  <script>
    
    $(document).ready(function(){
      

      $('#btn').attr('disabled', true);
      $('#companyname,#pcolor,#psize,#price,#pprice').keyup(function(){
        val1=$('#companyname').val();
        val2=$('#pcolor').val();
        val3=$('#psize').val();
        val4=$('#price').val();
        if(val1.length !== 0 && val2.length !== 0 && val3.length !== 0 && val4.length !== 0){
          $('#btn').attr('disabled', false);  
        }else{
          $('#btn').attr('disabled', true);
        }
      });


    });
  </script>

</body>



</html>
<?php



?>