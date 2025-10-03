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
           <a href="companies.php" class="btn btn-dark ms-2"><=Back</a>

          </div>
        <div class="row">

          <div class="col-lg-12">

            <!-- Row-1 -->

            <div class="row d-flex justify-content-between">

              <div class="formWrapper p-2">

                <div class="formdetails">

                  <h3 class="heading">Update Other Cashin ledger</h3>

                  <?php

                    if(isset($_GET['id']))

                    {



                         $id=$_GET['id'];

                         $run=mysqli_query($con,"SELECT   * FROM `cashin` WHERE id='$id'");


                      

                         while($row=mysqli_fetch_assoc($run))

                         {?>



                   

                  <form method="POST">

                    <div class="row d-flex">

                      

                      <div class="mt-1 col-4">

                        <label for="companyId" class="form-label text-dark ps-1"> Name:</label>

                        <input value="<?php echo $row['customer'];?>" tyce="text" class="form-control" id="name" name="name" /> </div>

                  

                        

                        <div class="mt-1 col-4">

                        <label for="companyName" class="form-label text-dark ps-1">Amount:</label>

                        <input type="text"  value="<?php echo $row['amount'];?>" class="form-control" id="amount" name="amount" /> </div>

                        <div class="mt-1 col-4">

                        <label for="companyName" class="form-label text-dark ps-1">Description:</label>

                        <input type="text"  value="<?php echo $row['description'];?>" class="form-control" id="des" name="des" /> </div>
                       

                      <div class="text-center mt-3">

                        <button type="submit" class="btn btn form-btn" name="btn">Save Changes </button>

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

     $amount=$_POST['amount'];

     $name=$_POST['name'];

     $des=$_POST['des'];

    

    

     $update="UPDATE `cashin` SET `customer`='$name',`amount`='$amount',`description`='$des' WHERE id='$id'";

     if(mysqli_query($con,$update))

     {
      
      
       
       
       echo "

        <script>alert('Cashin Ledger Updated Successfully')</script>

        ";
        echo "

        <script>window.location.href='other_cashin_ledger.php'</script>

        ";

     }else{

        echo "

        <script>alert('Fail to Update Other Cashin Ledger')</script>

        ";

     }





  }





?>