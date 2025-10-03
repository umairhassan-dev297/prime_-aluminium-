<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
 <style>



 </style>
<script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI=" crossorigin="anonymous"></script>

<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-ajaxy/1.6.1/scripts/jquery.ajaxy.min.js" integrity="sha512-bztGAvCE/3+a1Oh0gUro7BHukf6v7zpzrAb3ReWAVrt+bVNNphcl2tDTKCBr5zk7iEDmQ2Bv401fX3jeVXGIcA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> -->

<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>



<header class="top-header customer-header">

      <nav class="navbar navbar-expand-lg ">

        <div class="container-fluid">

    

        <a class="navbar-brand custom-logo color-white" style="margin-right: 900px;" href="dashboard.php">
          <h3 style="font-family:Serif;">Abid & Company</h3>
          <!-- <img src="assets/images/logo.png" alt=""> -->
      </a>

          <a class="color-white"  href="logout.php"><i class="fa-solid fa-right-from-bracket">logout</i></a>



        </div>

      </nav>

    </header>

    <!--end top header-->

    <main class="page-content customer-contnent">

      <div id="sidebar" class="collapse collapse-horizontal collapse border-end">

        <div id="sidebar-nav" class="sidebar-wrapper list-group border-0 rounded-0 text-sm-start min-vh-100">

          <ul class="metismenu" id="menu">

            <li>

              <a href="dashboard.php">

                <div class="parent-icon"><i class="bi bi-house-fill"></i> </div>

                <div class="menu-title">Dashboard</div>

              </a>

            </li>

            <li>

              <a href="javascript:;" class="has-arrow">

                <div class="parent-icon"><i class="bi bi-person-lines-fill"></i> </div>

                <div class="menu-title">Add Records</div>

              </a>

              <ul>

                <li> <a href="addNewProduct.php"><i class="bi bi-circle"></i>New Product</a> </li>

                <li> <a href="addNewCompany.php"><i class="bi bi-circle"></i>New Company</a> </li>

                <li> <a href="addNewCustomer.php"><i class="bi bi-circle"></i>New Customer</a> </li>
                <li> <a href="addNewstaff.php"><i class="bi bi-circle"></i>New Staff</a> </li>

              </ul>

            </li>

            <li>

              <a href="javascript:;" class="has-arrow">

                <div class="parent-icon"><i class="bi bi-file-person-fill"></i> </div>

                <div class="menu-title">Transactions</div>

              </a>

              <ul>

                <li> <a href="salesEntry.php"><i class="bi bi-circle"></i>Sale</a> </li>

                <li> <a href="purchaseEntry.php"><i class="bi bi-circle"></i>Purshase</a> </li>

                <li> <a href="cashbook.php"><i class="bi bi-circle"></i>Cash Book</a> </li>


                <!-- <li> <a href="customerPayment.php"><i class="bi bi-circle"></i>Cash In</a> </li>

                <li> <a href="companyPayment.php"><i class="bi bi-circle"></i>Cash Out</a> </li> -->

              </ul>

            </li>

            <li>

              <a href="javascript:;" class="has-arrow">

                <div class="parent-icon"><i class="bi bi-list-ul"></i> </div>

                <div class="menu-title">View Records</div>

              </a>

              <ul>

                <li> <a href="products.php"><i class="bi bi-circle"></i>View Products</a></li>

                <li> <a href="purchases.php"><i class="bi bi-circle"></i>View Purshase</a></li>

                <li> <a href="sales.php"><i class="bi bi-circle"></i>View Sale</a></li>

                <li> <a href="customers.php"><i class="bi bi-circle"></i>View Customers</a></li>
                
                <li> <a href="companies.php"><i class="bi bi-circle"></i>View Companies</a></li>

                <li> <a href="companies_payments.php"><i class="bi bi-circle"></i>View Company Cash out </a></li>
                <li> <a href="view_other_cashout.php"><i class="bi bi-circle"></i>View other Cash out </a></li>

                <li> <a href="customer_payments.php"><i class="bi bi-circle"></i>View Cash in</a></li>
                <li> <a href="staff.php"><i class="bi bi-circle"></i>View Staff</a></li>

              </ul>

            </li>

            <li>

              <a href="javascript:;" class="has-arrow">

                <div class="parent-icon"><i class="bi bi-cart-check-fill"></i> </div>

                <div class="menu-title">Reports</div>

              </a>

              <ul>

                <li> <a href="sale_bill_reports.php"><i class="bi bi-circle"></i>Bill / Invoice Reports</a></li>

                <li> <a href="purchases_reports.php"><i class="bi bi-circle"></i>Purshase Invoice Reports</a></li>

                <li> <a href="company_ledger_reports.php "><i class="bi bi-circle"></i>Company Ledger Reports</a></li>

                <li> <a href="customer_ledger_reports.php"><i class="bi bi-circle"></i>Customer Ledger Reports</a></li>
                <li> <a href="other_cashout_ledger.php"><i class="bi bi-circle"></i>Other CashOut ledger</a></li>
                <li> <a href="staff_ledger.php"><i class="bi bi-circle"></i> Staff ledger</a></li>
                <li> <a href="other_cashin_ledger.php"><i class="bi bi-circle"></i>Other CashIn ledger</a></li>
                <li> <a href="company_wise_stock_reports.php "><i class="bi bi-circle"></i>Company Wise Stock Report</a></li>

                <li> <a href="total_stock_reports.php"><i class="bi bi-circle"></i>Total Stock Report</a></li>

                <li> <a href="customer_credit_reports.php"><i class="bi bi-circle"></i>Customer Credit Reports</a></li>
                <li> <a href="company_credit_reports.php"><i class="bi bi-circle"></i>Company Credit Reports</a></li>
                <li> <a href="product_tracking_reports.php"><i class="bi bi-circle"></i>Product Tracking Reports</a></li>
                <!-- <li> <a href="cashbook_reports.php"><i class="bi bi-circle"></i>CashBook Reports</a></li> -->
              </ul>

            </li>

            <li>

              <a href="javascript:;" class="has-arrow">

                <div class="parent-icon"><i class="bi bi-table"></i> </div>

                <div class="menu-title">Changes</div>

              </a>

              <ul>

                <li> <a href="changePassword.php"><i class="bi bi-circle"></i>Change Password</a></li>

                <!-- <li> <a href="#"><i class="bi bi-circle"></i>Edit Rates</a></li> -->

                <!-- <li> <a href="#"><i class="bi bi-circle"></i>Update Inventory</a></li>

                <li> <a href=""><i class="bi bi-circle"></i>Change Database</a></li> -->

              </ul>

            </li>

          </ul>

        </div>

      </div>