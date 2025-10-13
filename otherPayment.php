<?php

session_start();

require_once('config/connection.php');

if(!isset($_SESSION['id']))

{

  header('Location:index.php');

}

$sql = "SELECT * FROM `companies` WHERE `status`=1";
$execute = mysqli_query($con,$sql);

$fetch_staff=mysqli_query($con,"SELECT * FROM `staff` WHERE `status`=1");





 if(isset($_POST['btn']))

 {

 

   $amount=$_POST['amount'];

   $type=$_POST['type'];
   $staff=$_POST['staff'] ?? '';

   $des=$_POST['des'];

 
  $date = date('Y-m-d');



   $ins="INSERT INTO `cashout`(`type`,`staff`, `amont`, `des`, `date`) VALUES
    ('$type','$staff','$amount','$des','$date')";

   
 
    if(mysqli_query($con,$ins))
    {
      echo "<script>alert('Record Added Successfully')</script>";
      echo "

      <script>window.location.href='otherPayment.php'</script>
 
      ";
    }

  

   }





   





 



?>



<!doctype html>

<html lang="en" class="light-theme">

<?php require_once('header.php');?>

<style>
  
</style>



<body>

  <!--start wrapper-->

  <div class="wrapper">

    <!--start top header-->

    <?php 

         include('sidebar/sidebar.php');

include('payments_cdn.php');

     ?>
     
       <div class="site-main-design full-show">

        <div class="input-group mb-4 mt-2"> <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>

          <!-- <input type="text" class="form-control rounded-0 border-0" placeholder="Search For Client"> -->
           <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>

        <div class="row">

          <div class="col-lg-10 col-md-12">

            <!-- Row-1 -->

            <div class="row d-flex justify-content-between">

              <div class="formWrapper p-2">

                <div class="formdetails">

                  <h3 class="heading">Cash Out</h3>

                  <form method="POST">

                    <div class="row">
                        <div class="col-auto">
                            <strong>Type:</strong>
                             <select name="type" id="type" class="form-control">
                              <option  selected disabled> Select type</option>
                               
                               <option value="other">Expense</option>
                             </select>

                        </div>
                       
                        <div class="col-auto">
                            <strong>Amount:</strong>
                            <input type="text" name="amount" class="form-control" id="">

                        </div>
                    
                        <div class="col-auto">
                            <strong>Description:</strong>
                            <input type="text" name="des" class="form-control" id="">

                        </div>
                        <div class="col-auto">
                            
                            <input type="submit" name="btn" class="btn btn-dark mt-4"  id="">

                        </div>

                     
                     

                  

                    </div>

                  </form>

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

  

  <!--app-->
  <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script> -->
  <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/js/bootstrap.min.js"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-ajaxy/1.6.1/scripts/jquery.ajaxy.min.js" integrity="sha512-bztGAvCE/3+a1Oh0gUro7BHukf6v7zpzrAb3ReWAVrt+bVNNphcl2tDTKCBr5zk7iEDmQ2Bv401fX3jeVXGIcA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
      <script>
         $(document).ready(function(){
          $('#staffdiv').hide();
           
             $('#type').change(function(){
            
               var type=$(this).val();
                 if(type=='salary')
                 {
                  $('#staffdiv').show();
                 }else{
                  $('#staffdiv').hide();
                 }

             });
         });
      </script>
  <style>
.selectpicker option
{
        border: none;
        background-color: white;
        outline: none;
      
        color: #14B1B2;
        font-weight: bold;
        font-size: 30px;
        margin: 0;
        padding-left: 0;
        margin-top: -20px;
        background: none;
    }
select.selectpicker
{
        border: none;
        background-color: white;
        outline: none;
      
        /* color: #14B1B2; */
        font-weight: bold;
        /* font-size: 30px; */
        margin: 0;
        padding-left: 0;
        margin-top: -20px;
        background: none;
    }</style>
<!-- Bootstrap bundle JS -->
<script src="assets/js/bootstrap.bundle.min.js"></script>
  <!--plugins-->
  <script src="assets/js/jquery.dataTables.min.js"></script>
  <script src="assets/js/dataTables.bootstrap5.min.js"></script>
  <script src="assets/js/table-datatable.js"></script>
  <script src="assets/js/metisMenu.min.js"></script>
  <!--app-->
  <script src="assets/js/app.js"></script>
 

 


</body>



</html>