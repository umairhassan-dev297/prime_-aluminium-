<?php
session_start();
  require_once('config/connection.php');
  if(!isset($_SESSION['id']))
  {
    header('Location:index.php');
  }

  // PRODUCT DETAILS
  $sql1="SELECT `pid` FROM products WHERE `status`=1";
  $run1=mysqli_query($con,$sql1);

// CUSROMERS DETAILS
  $sql2="SELECT `cid` FROM customers WHERE `status`=1";
  $run2=mysqli_query($con,$sql2);

  // COMPANIES DETAILS
  $sql3="SELECT `cid` FROM companies WHERE `status`=1";
  $run3=mysqli_query($con,$sql3);

  // PURCHASE DETAILS
  $sql4="SELECT `id` FROM purchase WHERE `status`=1";
  $run4=mysqli_query($con,$sql4);

  $sql5="SELECT `id` FROM sales WHERE `status`=1";
  $run5=mysqli_query($con,$sql5);

  $sql8="SELECT `amount` FROM sales WHERE `status`=1";
  $run8=mysqli_query($con,$sql8);

  
  $run6=mysqli_query($con,"SELECT SUM(advance) as tot_adv FROM `companies` WHERE `status`=1");


  $run7=mysqli_query($con,"SELECT SUM(balance) as tot_blc FROM `customers` WHERE `status`=1");

?>


<!doctype html>
<html lang="en" class="light-theme">

<?php require_once('header.php');?>


<body >
  <!--start wrapper-->
  <div class="wrapper">
    <!--start top header-->
    <?php 
         include('sidebar/sidebar.php');

     ?>
   

      <div class="site-main-design full-show">
        <div class="input-group mb-4 mt-2"> <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>
          <input type="hidden" class="form-control rounded-0 border-0" placeholder="Search For Client"> <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>
        <div class="row">
          <div class="col-12 col-lg-4">
            <div class="card radius-10 custom-shadow">
              <a href="products.php" class="manage-task">
                <div class="card-body">
                  <div class="d-flex align-items-center dashboard-items dashboard-items">
                    <div class="">
                      <h4 class="mb-1">Manage Products</h4> <span class="num-ox">
                        <?php
                        $sum1=0;
                        while($row1=mysqli_fetch_assoc($run1))
                        {
                          $sum1=$sum1+1;
                        }?> <?php echo $sum1;?>
                      </span> </div>
                    <div class="ms-auto widget-icon bg-orange text-white"> <i class="fa-brands fa-product-hunt"></i> </div>
                  </div>
                </div>
              </a>
            </div>
          </div>
          <div class="col-12 col-lg-4">
            <div class="card radius-10 custom-shadow">
              <a href="customers.php" class="manage-task">
                <div class="card-body">
                  <div class="d-flex align-items-center dashboard-items">
                    <div class="">
                      <h4 class="mb-1">Manage Customers</h4> <span class="num-ox">
                      <?php
                        $sum2=0;
                        while($row2=mysqli_fetch_assoc($run2))
                        {
                          $sum2=$sum2+1;
                        }?> <?php echo $sum2;?>
                      </span> </div>
                    <div class="ms-auto widget-icon bg-orange text-white"> <i class="fa-solid fa-person-military-pointing"></i></i> </div>
                  </div>
                </div>
              </a>
            </div>
          </div>
          <div class="col-12 col-lg-4">
            <div class="card radius-10 custom-shadow">
              <a href="companies.php" class="manage-task">
                <div class="card-body">
                  <div class="d-flex align-items-center dashboard-items">
                    <div class="">
                      <h4 class="mb-1">Manage Companies</h4> <span class="num-ox">
                      <?php
                        $sum3=0;
                        while($row3=mysqli_fetch_assoc($run3))
                        {
                          $sum3=$sum3+1;
                        }?> <?php echo $sum3;?>
                      </span> </div>
                    <div class="ms-auto widget-icon bg-orange text-white"><i class="fa-regular fa-building"></i> </div>
                  </div>
                </div>
              </a>
            </div>
          </div>
          <div class="col-12 col-lg-4">
            <div class="card radius-10 custom-shadow">
              <a href="sales.php" class="manage-task">
                <div class="card-body">
                  <div class="d-flex align-items-center dashboard-items">
                    <div class="">
                      <h4 class="mb-1">Manage Sales</h4> <span class="num-ox">
                     <?php
                     $totsale=0;
                     while($rowsale=mysqli_fetch_assoc($run5))
                     {
                      $totsale=$totsale+1;
                     }
                     echo $totsale;

                     ?>
                      </span> </div>
                    <div class="ms-auto widget-icon bg-orange text-white"> <i class="fa-solid fa-scale-unbalanced"></i> </div>
                  </div>
                </div>
              </a>
            </div>
          </div>
          <div class="col-12 col-lg-4">
            <div class="card radius-10 custom-shadow">
              <a href="purchases.php" class="manage-task">
                <div class="card-body">
                  <div class="d-flex align-items-center dashboard-items">
                    <div class="">
                      <h4 class="mb-1">Manage Purchase</h4> <span class="num-ox">
                      <?php
                        $sum4=0;
                        while($row4=mysqli_fetch_assoc($run4))
                        {
                          $sum4=$sum4+1;
                        } echo $sum4;?>
                      </span> </div>
                    <div class="ms-auto widget-icon bg-orange text-white"> <i class="fa-solid fa-cart-shopping"></i></div>
                  </div>
                </div>
              </a>
            </div>
          </div>
          <div class="col-12 col-lg-4">
            <div class="card radius-10 custom-shadow">
              <a href="company_ledger_reports.php" class="manage-task">
                <div class="card-body">
                  <div class="d-flex align-items-center dashboard-items">
                    <div class="">
                      <h4 class="mb-1">Company Balance</h4> <span class="num-ox">
                        <?php
                          $fetch_com_blc=mysqli_fetch_assoc($run6);
                          
                          echo $fetch_com_blc['tot_adv'];
                        ?>
                       
                      </span> </div>
                    <div class="ms-auto widget-icon bg-orange text-white"> <i class="fa-solid fa-money-check-dollar"></i> </div>
                  </div>
                </div>
              </a>
            </div>
          </div>
          <div class="col-12 col-lg-4">
            <div class="card radius-10 custom-shadow">
              <a href="customer_ledger_reports.php" class="manage-task">
                <div class="card-body">
                  <div class="d-flex align-items-center dashboard-items">
                    <div class="">
                      <h4 class="mb-1">Customer Balance</h4> <span class="num-ox">
                        <?php
                          $fetch_7= mysqli_fetch_assoc($run7);
                          echo $fetch_7['tot_blc'];


                        ?>
                      </span> </div>
                    <div class="ms-auto widget-icon bg-orange text-white"><i class="fa-solid fa-money-check-dollar"></i></div>
                  </div>
                </div>
              </a>
            </div>
          </div>
          <div class="col-12 col-lg-4">
            <div class="card radius-10 custom-shadow">
              <a href="sales.php " class="manage-task">
                <div class="card-body">
                  <div class="d-flex align-items-center dashboard-items">
                    <div class="">
                      <h4 class="mb-1">Total Sales</h4> <span class="num-ox">
                      <?php
                        $sum8=0;
                        while($row8=mysqli_fetch_assoc($run8))
                        {
                          $sum8=$sum8+$row8['amount'];
                        }?> <?php echo $sum8;?>
                      </span> </div>
                    <div class="ms-auto widget-icon bg-orange text-white"><i class="fa-solid fa-universal-access"></i> </div>
                  </div>
                </div>
              </a>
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
          <div class="col-12 col-lg-4">
            <div class="card radius-10 custom-shadow">
              <a href="sales.php " class="manage-task">
                <div class="card-body">
                  <div class="d-flex align-items-center dashboard-items">
                    <div class="">
                      <h4 class="mb-1">Cash in Hands</h4> <span class="num-ox">
                      <?php
                           echo ($tot_cus['customer_payments']+$tot_cashin['other_cashin'])
                           -
                           ($tot_company['tot_newpayment']+$tot_cashout['tot_cashout']+$tot_staff['staff_payments']);
                        ?>
                      </span> </div>
                    <div class="ms-auto widget-icon bg-orange text-white"><i class="fa-solid fa-universal-access"></i> </div>
                  </div>
                </div>
              </a>
            </div>
          </div>
          <!-- <div class="col-12 col-lg-4">
            <div class="card radius-10 custom-shadow">
              <a href="" class="manage-task">
                <div class="card-body">
                  <div class="d-flex align-items-center dashboard-items">
                    <div class="">
                      <h4 class="mb-1">Credit Page</h4> <span class="num-ox">
                        17
                      </span> </div>
                    <div class="ms-auto widget-icon bg-orange text-white"><i class="fa-solid fa-credit-card"></i> </div>
                  </div>
                </div>
              </a>
            </div>
          </div>
        </div>
      </div> -->


    </main>
    <div class="overlay nav-toggle-icon"></div>
    <!--end overlay-->
    <!--Start Back To Top Button--><a href="javaScript:;" class="back-to-top"><i class='bi bi-arrow-up'></i></a>
    <!--End Back To Top Button-->
  </div>
  <?php include('footer.php');?>

  
</body>

</html>