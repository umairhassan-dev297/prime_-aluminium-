<?php

session_start();

require_once('config/connection.php');

if(!isset($_SESSION['id']))

{

  header('Location:index.php');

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
           <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>
           <a href="viewpurchases.php" class="btn btn-dark ms-2"><=Back</a>
          </div>

        <div class="row">

          <div class="col-lg-12">

            <!-- Row-1 -->

            <div class="row d-flex justify-content-between">

              <div class="formWrapper p-2">

                <div class="formdetails">

                 <h3 class="heading">Update Purchase</h3>

                  <?php

                    if(isset($_GET['id']))

                    {

                         $id=$_GET['id'];

                         $sql="SELECT * FROM purchase WHERE id='$id'";

                         $run=mysqli_query($con,$sql);

                         while($row=mysqli_fetch_assoc($run))

                         {?>



                   

                  <form method="POST">

                    <div class="row d-flex">

                      <div class="mt-1 col-4">

                        <label for="productId" class="form-label text-dark ps-1">Product Code:</label>

                        <input type="text" value="<?php echo $row['productid']; ?>" class="form-control" id="pid" name="pid" /> </div>

                      <div class="mt-1 col-4">

                        <label for="companyId" class="form-label text-dark ps-1">Product Name:</label>

                        <input value="<?php echo $row['pname'];?>" type="text" class="form-control" id="pname" name="pname" /> </div>

                            <div class="mt-1 col-4">

                        <label for="companyId" class="form-label text-dark ps-1">Company id:</label>

                        <input value="<?php echo $row['company_id'];?>" type="text" class="form-control" id="pname" name="cid" /> </div>

                            <div class="mt-1 col-4">

                        <label for="companyId" class="form-label text-dark ps-1">Company Name:</label>

                        <input value="<?php echo $row['company_name'];?>" type="text" class="form-control" id="pname" name="cname" /> </div>
                      <div class="mt-1 col-4">

                        <label for="companyId" class="form-label text-dark ps-1"> Invoice:</label>

                        <input value="<?php echo $row['invoice'];?>" type="text" class="form-control" id="pname" name="invoice" /> </div>

                     
                        <div class="mt-1 col-4">

                        <label for="companyName" class="form-label text-dark ps-1">Color:</label>

                        <input  value="<?php echo $row['color'];?>" type="text" class="form-control" id="color" name="color" /> </div>

                        <div class="mt-1 col-4">

                        <label for="companyName" class="form-label text-dark ps-1">Size:</label>

                        <input type="text"  value="<?php echo $row['size'];?>" class="form-control" id="size" name="size" /> </div>
                       <div class="mt-1 col-4">

                        <label for="companyId" class="form-label text-dark ps-1"> Rack:</label>

                        <input value="<?php echo $row['rack'];?>" type="text" class="form-control" id="pname" name="rack" /> </div>
                     <div class="mt-1 col-4">

                        <label for="companyId" class="form-label text-dark ps-1"> Quantity:</label>

                        <input value="<?php echo $row['qty'];?>" type="text" class="form-control" id="pname" name="qty" /> </div>
                     <div class="mt-1 col-4">

                        <label for="companyId" class="form-label text-dark ps-1"> Rate:</label>

                        <input value="<?php echo $row['rate'];?>" type="text" class="form-control" id="pname" name="rate" /> </div>
                     <div class="mt-1 col-4">

                        <label for="companyId" class="form-label text-dark ps-1"> %age:</label>

                        <input value="<?php echo $row['age'];?>" type="text" class="form-control" id="pname" name="age" /> </div>
                       <div class="mt-1 col-4">

                        <label for="companyId" class="form-label text-dark ps-1"> Discount:</label>

                        <input value="<?php echo $row['discount'];?>" type="text" class="form-control" id="pname" name="discount" /> </div>
                         <div class="mt-1 col-4">

                        <label for="companyId" class="form-label text-dark ps-1"> Others:</label>

                        <input value="<?php echo $row['others'];?>" type="text" class="form-control" id="pname" name="others" /> </div>
                  <div class="mt-1 col-4">

                        <label for="companyId" class="form-label text-dark ps-1"> Amount:</label>

                        <input value="<?php echo $row['amount'];?>" type="text" class="form-control" id="pname" name="amount" /> </div>

                        <!-- <div class="mt-1 col-4">

                        <label for="companyName" class="form-label text-dark ps-1">P-Price:</label>

                        <input type="text"  value="<?php echo $row['pprice'];?>" class="form-control" id="pprice" name="pprice" /> </div> -->

                       
                      <div class="text-center mt-3">

                        <button type="submit" class="btn btn form-btn" name="btn">Update Purchase </button>

                      </div>

                    </div>

                  </form>

                  <?php  }



}

?>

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

</body>



</html>



<?php



//// PRODUCT UPDATE CODE



  if(isset($_POST['btn']))

  {

     $pid=$_POST['pid'];

     $pname=$_POST['pname'];
     $cid=$_POST['cid'];
     $cname=$_POST['cname'];
     $invoice=$_POST['invoice'];
    

     $color=$_POST['color'];

     $size=$_POST['size'];

     $rack=$_POST['rack'];

     $qty=$_POST['qty'];

     $rate=$_POST['rate'];
     $age=$_POST['age'];
     $discount=$_POST['discount'];
     $others=$_POST['others'];
     $amount=$_POST['amount'];



    

     $update="UPDATE `purchase` SET `productid`='$pid',`pname`='$pname',`company_id`='$cid',`company_name`='$cname',
     `invoice`='$invoice',`rack`='$rack',`age`='$age',`discount`='$discount',`others`='$others',`amount`='$amount',

     `color`='$color',`size`='$size',`rate`='$rate',`qty`='$qty'  WHERE id='$id'";

     if(mysqli_query($con,$update))

     {

        echo "

        <script>alert('Purchase Updated Successfully')</script>

        ";

     }else{

        echo "

        <script>alert('Fail to Update purchase')</script>

        ";

     }





  }





?>