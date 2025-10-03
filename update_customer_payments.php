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
           <a href="customer_payments.php" class="btn btn-dark ms-2"><=Back</a>

          </div>

        <div class="row">

          <div class="col-lg-12">

            <!-- Row-1 -->

            <div class="row d-flex justify-content-between">

              <div class="formWrapper p-2">

                <div class="formdetails">

                  <h3 class="heading">Update Company</h3>

                  <?php

                    if(isset($_GET['id']))

                    {



                         $id=$_GET['id'];

                         $sql="SELECT * FROM customer_payments WHERE id='$id'";

                         $run=mysqli_query($con,$sql);

                         while($row=mysqli_fetch_assoc($run))

                         {?>



                   

                  <form method="POST">

                    <div class="row d-flex">

                      <div class="mt-1 col-4">

                        <label for="productId" class="form-label text-dark ps-1">Company Code/id:</label>

                        <input type="text" value="<?php echo $row['cid']; ?>" class="form-control" id="cid" name="cid" /> </div>

                      <div class="mt-1 col-4">

                        <label for="companyId" class="form-label text-dark ps-1"> Name:</label>

                        <input value="<?php echo $row['name'];?>" tyce="text" class="form-control" id="cname" name="cname" /> </div>

                  

                        

                        <div class="mt-1 col-4">

                        <label for="companyName" class="form-label text-dark ps-1">OldBalance:</label>

                        <input type="text"  value="<?php echo $row['oldbalance'];?>" class="form-control" id="oldbalance" name="oldbalance" /> </div>

                         <div class="mt-1 col-4">

                        <label for="companyName" class="form-label text-dark ps-1">Payment:</label>

                        <input type="text"  value="<?php echo $row['payments'];?>" class="form-control" id="payment" name="payment" /> </div>

                       <div class="mt-1 col-4">

                        <label for="companyName" class="form-label text-dark ps-1">NewBalance:</label>

                        <input type="text"  value="<?php echo $row['newbalance'];?>" class="form-control" id="newbalance" name="newbalance" /> </div>
                        <div class="mt-1 col-4">

                        <label for="companyName" class="form-label text-dark ps-1">Date:</label>

                        <input type="text"  value="<?php echo $row['date'];?>" class="form-control" id="date" name="date" /> </div>
                      <div class="mt-1 col-6">

                        <label for="companyId" class="form-label text-dark ps-1">Description</label>
                        <textarea id=""   class="form-control" name="description" rows="4" cols="50">
                        <?php echo $row['description']; ?>

                        </textarea>


                      </div>
                      <div class="text-center mt-3">

                        <button type="submit" class="btn btn form-btn" name="btn">Update Customer Payment</button>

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

     $cid=$_POST['cid'];

     $cname=$_POST['cname'];

     $oldbalance=$_POST['oldbalance'];
     $payment=$_POST['payment'];
     $newbalance=$_POST['newbalance'];
     $description=$_POST['description'];
     $date=$_POST['date'];
  

    

    

     $update="UPDATE `customer_payments` SET `cid`='$cid',`name`='$cname', `oldbalance`='$oldbalance',
     `date`='$date',`payments`='$payment',`newbalance`='$newbalance',`description`='$description' WHERE id='$id'";

     if(mysqli_query($con,$update))

     {

        echo "

        <script>alert('Company Updated Successfully')</script>

        ";

     }else{

        echo "

        <script>alert('Fail to Update Company')</script>

        ";

     }





  }





?>