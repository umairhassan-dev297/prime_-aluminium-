<?php

    session_start();

    require_once('config/connection.php');
    $today=date('Y-m-d');
    $iderrors = ''; 
    $cashin=mysqli_query($con,"SELECT payments FROM `customer_payments` WHERE `date`='$today'");
    $other_cashin=mysqli_query($con,"SELECT SUM(amount) AS tot_amount FROM `cashin` WHERE status=1 AND date='$today'");
    $other_cashin=mysqli_fetch_assoc($other_cashin);

    $cashout=mysqli_query($con,"SELECT newpayment FROM company_payments WHERE `date`='$today'");
   
    $rcamount=mysqli_query($con,"SELECT SUM(balance) as tbalance FROM `customers` WHERE `status`=1");
     $total_rc= mysqli_fetch_assoc($rcamount);
     $amountrc=$total_rc['tbalance'];
     $pyamount=mysqli_query($con,"SELECT SUM(advance) as t_balance FROM `companies` WHERE `status`=1");
     $total_py=mysqli_fetch_assoc( $pyamount);
     $amountpy=$total_py['t_balance'];

     $other=mysqli_query($con,"SELECT SUM(amont) as tamount FROM `cashout` WHERE `date`='$today'");
     $fetch_a=mysqli_fetch_assoc($other);
     $tot_a=$fetch_a['tamount'];

     $tot_staff_payments=mysqli_query($con,"SELECT SUM(amount) AS tot_staff_amount FROM `staffpayment` WHERE status=1 AND date='$today'");
      $tot_staff=mysqli_fetch_assoc($tot_staff_payments);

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

          <!-- <input type="text" class="form-control rounded-0 border-0" placeholder="Search For Client">  -->
          <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>

        <div class="row">

          <div class="col-lg-12">

            <!-- Row-1 -->

            <div class="row d-flex justify-content-between">

              <div class="formWrapper p-2">

                <div class="formdetails">

                  <h3 class="heading text-center">CashBook</h3>
                 
                  <div class="mt-2 mb-2"><?php echo $iderrors;?></div>

                <div class="width-50">
                  <form method="POST">

                    <div class="row d-flex">

                    <div class="row mt-2 mb-2 fw-bold text-white">
                          <!-- <div class="col-6">
                              <span>Amount Receiable:<?php echo $amountrc;?></span>
                          </div>
                          <div class="col-6">
                              <span>Amount Payable:<?php echo $amountpy;?></span>
                          </div> -->

                        </div>

                      <div class="mt-1 col-6">
                        
                
                             <div>
                                <a href="customerPayment.php" class="btn btn-light "> Cash in</a>
                                <a href="othercashin.php" class="btn btn-light ">Others</a>

                             </div>
                                
                              <div class="text-light fw-bold mt-5">
                                Today Total CashIn:<?php 
                                  $total_cashin=0;
                                  while($inrow=mysqli_fetch_assoc($cashin))
                                  {
                                    $total_cashin=$total_cashin+$inrow['payments'];
                                  }
                                  echo $total_cashin+ $other_cashin['tot_amount'];
                                  ?>
                               

                              </div>                            

                   

                        </div>

                      <div class="mt-1 col-6">

                             <div>
                          
                                <a href="companyPayment.php" class="btn btn-light "> Cash to Company</a>
                                <a href="staffPayment.php" class="btn btn-light ">Staff</a>
                                <a href="otherPayment.php" class="btn btn-light mt-2">Others</a>

                             </div>
                             <div class="text-light fw-bold mt-5">
                                Today Total CashOut:<?php 
                                  $total_cashout=0;
                                  while($outrow=mysqli_fetch_assoc($cashout))
                                  {
                                    $total_cashout=$total_cashout+$outrow['newpayment'];
                                  }
                                  echo $total_cashout+$tot_a+$tot_staff['tot_staff_amount'];
                                  ?>

                              </div>    


                     

                    </div>

                    <!-- // CASH IN HANDS CODE -->
                    <?php
                         $customer_payments=mysqli_query($con,"SELECT SUM(payments) AS customer_payments FROM `customer_payments` WHERE status=1");
                        $tot_cus=mysqli_fetch_assoc($customer_payments);

                        $other_cashin=mysqli_query($con,"SELECT sum(amount) AS other_cashin FROM `cashin` WHERE status=1");
                        $tot_cashin=mysqli_fetch_assoc($other_cashin);

                        $company_payments=mysqli_query($con,"SELECT SUM(newpayment) AS tot_newpayment FROM `company_payments` WHERE status=1");
                        $tot_company=mysqli_fetch_assoc($company_payments);

                        $other_cashout=mysqli_query($con,"SELECT SUM(amont) AS tot_cashout FROM `cashout` WHERE status=1");
                        $tot_cashout=mysqli_fetch_assoc($other_cashout);

                        $staff_payments=mysqli_query($con,"SELECT SUM(amount) AS staff_payments FROM `staffpayment` WHERE status=1");
                        $tot_staff=mysqli_fetch_assoc($staff_payments);
                    ?>
                    <div class="mt-2">
                      <strong class="fw-bold text-light">Total Cash in Hands:<?php
                           echo ($tot_cus['customer_payments']+$tot_cashin['other_cashin'])
                           -
                           ($tot_company['tot_newpayment']+$tot_cashout['tot_cashout']+$tot_staff['staff_payments']);
                        ?></strong>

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

 

</body>



</html>