<?php

session_start();

require_once('config/connection.php');

if(!isset($_SESSION['id']))

{

  header('Location:index.php');

}

$sql = "SELECT `cname` FROM `customers` WHERE `status`=1";
$execute = mysqli_query($con,$sql);






 if(isset($_POST['btn']))

 {

 

   $cid=$_POST['cid'];

   $name=$_POST['name'];

   $paymenttype='';

   $oldbalance=$_POST['balance'];

   $description=$_POST['description'];
   $payment=$_POST['payment'];
   $newbalance=$oldbalance-$payment;

  //  $date=$_POST['date'];

    if($newbalance>0)
    {
      $paymenttype="DR";
    }else{
      $paymenttype="CR";

    }



  $date = $_POST['date'];


$description=$_POST['description'];
   $ins="INSERT INTO `customer_payments`(`cid`, `name`, `oldbalance`, `date`, `payments`, `newbalance`,`description`,`dr/cr`)
    VALUES ('$cid','$name','$oldbalance','$date','$payment','$newbalance','$description','$paymenttype')";

   if(mysqli_query($con,$ins))

   {
    $cusid=mysqli_query($con,"SELECT customer_id FROM customer_payments_details WHERE customer_id='$cid'");
     
       if(mysqli_num_rows($cusid)>0)
       {
         mysqli_query($con,"UPDATE `customer_payments_details` SET `total_balance`=$newbalance WHERE customer_id='$cid'");
       
       }else{
        mysqli_query($con,"INSERT INTO `customer_payments_details`(`customer_id`, `customer_name`, `total_balance`) 
        VALUES ('$cid','$name','$newbalance')");

       }

    $update = "UPDATE customers SET balance='$newbalance' WHERE cid='$cid'";
    if(mysqli_query($con,$update))
    {
      echo "<script>alert('Record Added Successfully')</script>";
      echo "

      <script>window.location.href='customerPayment.php'</script>
 
      ";
    }

  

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


include('payments_cdn.php');
     ?>
     

      <div class="site-main-design full-show">

        <div class="input-group mb-4 mt-2"> <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>

          <!-- <input type="text" class="form-control rounded-0 border-0" placeholder="Search For Client">  -->
          <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>

        <div class="row">

          <div class="col-lg-10 col-md-12">

            <!-- Row-1 -->

            <div class="row d-flex justify-content-between">

              <div class="formWrapper p-2">

                <div class="formdetails">

                  <h3 class="heading mb-3">Cash in</h3>

                  <form method="POST">

                    <div class="">
                    
                     
                     

                      <div class="mt-1 mb-1 col-12">
                        

                        <label for="companyName" class="form-label text-dark ps-1">Select Name:</label>

                        
                         <!-- <input autocomplete="off" list="browsers" class="form-control" name="name" id="name">  -->
                         <!-- style="-webkit-appearance: none;" -->

                            <select name="name" id="name" class="selectpicker des" data-show-subtext="false" data-live-search="true">
                            <option value="" selected disabled>Select One</option>
                            <?php
                             while($row=mysqli_fetch_assoc($execute))
                             {?>
                               
                                <option value="<?php echo $row['cname'];?>"><?php echo $row['cname'];?></option>
                            <?php }

                            ?>
                             
                           </select> 
                           <!-- <input type="text" name="" class="border-light rounded" placeholder=" Invoice No" style="width: 120px; height:33px"  id=""> -->
                          <div id="data" class="row d-flex">
                             
                      </div>

                    

                      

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

  

 
  <!--app-->
  <!--app-->
  <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/js/bootstrap.min.js"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-ajaxy/1.6.1/scripts/jquery.ajaxy.min.js" integrity="sha512-bztGAvCE/3+a1Oh0gUro7BHukf6v7zpzrAb3ReWAVrt+bVNNphcl2tDTKCBr5zk7iEDmQ2Bv401fX3jeVXGIcA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

 <style>
.selectpicker option
{
        border: none;
        background-color: white;
        outline: none;
        /* -webkit-appearance: none;
        -moz-appearance : none; */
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
        /* -webkit-appearance: none;
        -moz-appearance : none; */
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
 <script>
 
    $(document).ready(function(){
      $('#name').change(function(){
     var val=   $('#name').val();
    //  alert(a);
      $.ajax({
        url:"customerpaymentajax.php",
        method:"POST",
        data:{val:val},
        success:function(data){
          $("#data").html(data);

        }

      });

      });

    });
  </script>

</body>



</html>