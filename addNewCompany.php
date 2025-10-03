<?php

session_start();

require_once('config/connection.php');
$iderrors="";

if(!isset($_SESSION['id']))

{

  header('Location:index.php');

}
$sql="SELECT `cid` FROM companies ORDER BY `cid` DESC LIMIT 1";
 $run=mysqli_query($con,$sql);

$iderror=$nameerror=$cityerror=$phoneerror="";
     if(isset($_POST['btn']))

     {
      $slc="SELECT cid FROM companies";
      $execute=mysqli_query($con,$slc);
      while($row=mysqli_fetch_assoc($execute))
      {
        $id=$row['cid'];
      }
     

      $cid=$_POST['cid'];

      $cname=$_POST['cname'];

      $ccity=$_POST['ccity'];
      $phone=$_POST['phone'];
      // $advance=$_POST['advance'];
     

      $date=date('Y-m-d');
     if(empty($cname))
      {
        $nameerror="Enter Company Name";
      }elseif(empty($ccity))
      {
        $cityerror="Enter City";
      }
     
       else{
     
 
 



      $ins="INSERT INTO `companies`(`cname`, `ccity`,`date`,`phone`, `advance`)

       VALUES ('$cname','$ccity','$date','$phone',0)";

       if(mysqli_query($con,$ins))

       {

        echo "

        <script>alert('Company Added Successfuly')</script>

        ";
        echo "

        <script>window.location.href='addNewCompany.php'</script>

        ";

      //  header("Location:addNewCompany.php");

      //  exit();

       }else{

        echo "

        <script>alert('Fail to Add Company')</script>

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



     ?>

      <div class="site-main-design full-show">

        <div class="input-group mb-4 mt-2"> <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>

          <!-- <input type="text" class="form-control rounded-0 border-0" placeholder="Search For Client"> -->
           <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>

        <div class="row">

          <div class="col-lg-12">

            <!-- Row-1 -->

            <div class=" row d-flex justify-content-between">

              <div class="formWrapper p-2">

                <div class="formdetails">

                  <h3 class="heading text-center">Add New Company</h3>
                 
                  <div class="mt-2 mb-2"><?php echo  $iderrors;?></div>

                  <div class="width-50">

                  <form method="POST">

                    <div class="row d-flex">

                      <div class="mt-1 col-6">

                        <label for="productId" class="form-label text-light ps-1">Company ID:</label>
                        <?php 
                        if(mysqli_num_rows($run)<1)
                        {?>
                          <input type="text" readonly class="form-control" value="1" id="cid" name="cid" /> 


                      <?php  }else{
                      while($data=mysqli_fetch_assoc($run))
                      {
                       $cidno= $data['cid']+1;

                        ?>
                          <input type="text" readonly class="form-control" value="<?php echo $cidno;?>" id="cid" name="cid" /> 
                      <?php } }
                    ?> 
                       </div>

                      <div class="mt-1 col-6">

                        <label for="companyId" class="form-label text-light ps-1">Company Name:</label>

                        <input type="text" class="form-control" id="cname" name="cname" />
                        <span class="error"><?php echo $nameerror; ?></span> </div>

                      <div class="mt-1 col-6">

                        <label for="companyName" class="form-label text-light mt-3 ps-1">Company City:</label>

                        <input type="text" class="form-control" id="ccity" name="ccity" />
                        <span class="error"><?php echo $cityerror; ?></span></div>
                         <div class="mt-1 col-6">

                        <label for="companyName" class="form-label text-light ps-1 mt-3">Company Phone Number: <span class="text-danger">(Optional)</span></label>

                        <input type="number" class="form-control" id="phone" name="phone" />
                        
                         <!-- <div class="mt-1 col-4">

                        <label for="companyName" class="form-label text-dark ps-1">Advance Payment:</label>

                        <input type="text" class="form-control" id="advance" name="advance" /> </div> -->
                         <!-- <div class="mt-1 col-4">

                        <label for="companyName" class="form-label text-dark ps-1">Unpaid Payment:</label>

                        <input type="text" class="form-control" id="unpaid" name="unpaid" /> </div> -->

                      <div class="text-center mt-3">

                        <button type="submit" class="btn btn form-btn" id="btn" name="btn"> Add Company </button>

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
      $('#ccity,#cname').keyup(function(){
        val1=$('#cname').val();
        val2=$('#ccity').val();
       
        if(val1.length !== 0 && val2.length !== 0 ){
          $('#btn').attr('disabled', false);  
        }else{
          $('#btn').attr('disabled', true);
        }
      });


    });
  </script>

</body>



</html>