<?php
session_start();
require_once('config/connection.php');
$totaloldbalance = $totalpayments = $totalnewbalance = 0;

if(!isset($_SESSION['id'])) {
    header('Location:index.php');
    exit;
}

// FETCH CUSTOMER NAME FROM CUSTOMER TABLE
$fetch_customers = mysqli_query($con, "SELECT DISTINCT customer_name, id, total_balance FROM `customer_payments_details` WHERE `status`=1");

$query_cus = mysqli_query($con, "SELECT SUM(balance) AS `current_balance` FROM customers WHERE `status`=1");
$fetch_blc = mysqli_fetch_assoc($query_cus);
$current_balance = $fetch_blc['current_balance'];

// ✅ PAGINATION CONFIGURATION
$records_per_page = 25; // Changed to 10 as per screenshot
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;
$offset = ($page - 1) * $records_per_page;

// ✅ FILTER VARIABLES
$date1 = $date2 = '';
$is_filtered = false;
$where_condition = "WHERE status=1";

// ✅ Handle Filter (Date Range)
if(isset($_POST['btn']) && !empty($_POST['date1']) && !empty($_POST['date2'])) {
    $date1 = mysqli_real_escape_string($con, $_POST['date1']);
    $date2 = mysqli_real_escape_string($con, $_POST['date2']);
    $is_filtered = true;
    
    // Get customer IDs from customer_payments within date range
    $customer_ids_sql = "SELECT DISTINCT cid FROM customer_payments WHERE date BETWEEN '$date1' AND '$date2' AND status=1";
    $customer_ids_result = mysqli_query($con, $customer_ids_sql);
    
    $customer_ids = [];
    if($customer_ids_result && mysqli_num_rows($customer_ids_result) > 0) {
        while($row = mysqli_fetch_assoc($customer_ids_result)) {
            $customer_ids[] = $row['customer_id'];
        }
    }
    
    if(!empty($customer_ids)) {
        $customer_ids_str = implode(',', $customer_ids);
        $where_condition .= " AND customer_id IN ($customer_ids_str)";
    } else {
        $where_condition .= " AND 1=0"; // No results if no customers found in date range
    }
}

// ✅ Count total records WITH FILTER
$total_records_query = mysqli_query($con, "SELECT COUNT(DISTINCT customer_id) AS total FROM customer_payments_details $where_condition");
$total_records_row = mysqli_fetch_assoc($total_records_query);
$total_records = $total_records_row['total'] ?? 0;
$total_pages = ceil($total_records / $records_per_page);

// ✅ Fetch paginated data WITH FILTER
$sql = "SELECT DISTINCT customer_id, customer_name, total_balance 
        FROM customer_payments_details 
        $where_condition 
        ORDER BY customer_id DESC 
        LIMIT $offset, $records_per_page";
$run = mysqli_query($con, $sql);

// Calculate total balance based on filtered data
$totaloldbalance = 0;
if($run && mysqli_num_rows($run) > 0) {
    while($row = mysqli_fetch_assoc($run)) {
        $totaloldbalance += $row['total_balance'] ?? 0;
    }
    // Reset pointer for display
    mysqli_data_seek($run, 0);
}

// PRODUCTS DELETE CODE
if(isset($_GET['del'])) {
    $dell_id = $_GET['del'];
    $dell = "DELETE FROM purchase WHERE id='$dell_id'";
    if(mysqli_query($con, $dell)) {
        echo "<script>alert('Purchase Deleted Successfully')</script>";
    } else {
        echo "<script>alert('Fail to Delete Purchase')</script>";
    }
}
?>

<!doctype html>
<html lang="en" class="light-theme">
<?php require_once('header.php');?>

<style>
.dataTables_paginate,
.dataTables_info {
  display: none !important;
}
</style>
<body>

  <!--start wrapper-->
  <div class="wrapper">

    <?php include('sidebar/sidebar.php'); ?>

    <div class="text-center"><h3>Customer Ledger Reports</h3></div>
    
    <div class="site-main-design full-show">
      <div class="input-group mb-4 mt-2"> 
        <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none">
          <i class="bi bi-list bi-lg py-2 p-1"></i> Menu
        </a>
        <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none">
          <i class="bi bi-list bi-lg py-2 p-1"></i> Menu
        </a> 
      </div>

      <div class="card">
        <!-- DATE FILTER FORM - Screenshot ke according -->
        <div class="card-header py-3">
          <form method="POST" action="">
            <div class="row align-items-end">
              <div class="col-md-2">
                <label class="form-label">Date-From</label>
                <input type="date" name="date1" class="form-control" value="<?php echo $date1; ?>">
              </div>
              <div class="col-md-2">
                <label class="form-label">Date-To</label>
                <input type="date" name="date2" class="form-control" value="<?php echo $date2; ?>">
              </div>
              <div class="col-md-3">
                <button type="submit" name="btn" class="btn btn-primary w-50">Filter Data</button>
              </div>
              
            </div>
          </form>
          
          <?php if($is_filtered): ?>
            <div class="mt-2 alert alert-info py-2">
              <small>Showing filtered records from <strong><?php echo $date1; ?></strong> to <strong><?php echo $date2; ?></strong></small>
            </div>
          <?php endif; ?>
        </div>

        <div class="card-body">
          <!-- ACTION BUTTONS - Screenshot ke according -->
          <div class="row mb-3">
            <div class="col-md-6">
              <a href="all_customer_ledger_print.php<?php echo $is_filtered ? '?date1='.$date1.'&date2='.$date2 : ''; ?>" class="btn btn-primary">
                Print
              </a>
              <a href="export_customer_ledger.php<?php echo $is_filtered ? '?date1='.$date1.'&date2='.$date2 : ''; ?>" class="btn btn-primary">
                Export All To Excel
              </a>
            </div>
     
          </div>

          <div class="table-responsive">
            <table id="dataTable" class="table align-middle table-striped">
              <thead class="table-light">
                <tr>
                  <th>Sr no</th>
                  <th>Customer Name</th>
                  <th>Total Balance</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody id="search_data">
                <?php 
                $sno = ($page - 1) * $records_per_page + 1;
                if($run && mysqli_num_rows($run) > 0) {
                  while($row = mysqli_fetch_assoc($run)) {
                ?>
                    <tr id="<?php echo $row['customer_id'];?>">
                      <td><?php echo $sno++; ?></td>
                      <td><?php echo $row['customer_name']; ?></td>
                      <td>₹<?php echo number_format($row['total_balance'], 2); ?></td>
                      <td>
                        <a href="view_customer_ledger_reports.php?id=<?php echo $row['customer_id'].($is_filtered ? '&date1='.$date1.'&date2='.$date2 : ''); ?>" class="btn btn-sm btn-outline-danger">
                          <i class="fa-solid fa-eye"></i> View
                        </a>
                        <a href="print_customer_ledger_reports.php?id=<?php echo $row['customer_id'].($is_filtered ? '&date1='.$date1.'&date2='.$date2 : ''); ?>" class="btn btn-sm btn-outline-primary">
                          <i class="fa-solid fa-print"></i> Print
                        </a>
                      </td>
                    </tr>
                <?php 
                  }
                } else {
                ?>
                  <tr>
                    <td colspan="4" class="text-center">
                      <?php echo $is_filtered ? 'No records found for the selected date range' : 'No records found'; ?>
                    </td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>

            <!-- PAGINATION LINKS -->
            <div class="d-flex justify-content-between align-items-center mt-3">
              <div>
                Showing <?php echo ($total_records > 0) ? min(($page - 1) * $records_per_page + 1, $total_records) : 0; ?> to 
                <?php echo ($total_records > 0) ? min($page * $records_per_page, $total_records) : 0; ?> of 
                <?php echo $total_records; ?> entries
              </div>
              
              <nav aria-label="Page navigation example">
                <ul class="pagination pagination-sm">
                  <?php
                  // Create query string for filters
                  $filter_query = '';
                  if($is_filtered) {
                      $filter_query = '&date1='.$date1.'&date2='.$date2;
                  }
                  ?>
                  
                  <!-- Previous Button -->
                  <?php if($page > 1): ?>
                    <li class="page-item">
                      <a class="page-link" href="?page=<?php echo $page-1 . $filter_query; ?>">Previous</a>
                    </li>
                  <?php endif; ?>

                  <!-- Dynamic Numbered Links -->
                  <?php 
                  $range = 2;
                  $start = max(1, $page - $range);
                  $end = min($total_pages, $page + $range);

                  if ($start > 1) {
                      echo '<li class="page-item"><a class="page-link" href="?page=1'.$filter_query.'">1</a></li>';
                      if ($start > 2) echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                  }

                  for ($i = $start; $i <= $end; $i++) {
                      $active = ($i == $page) ? 'active' : '';
                      echo '<li class="page-item '.$active.'"><a class="page-link" href="?page='.$i.$filter_query.'">'.$i.'</a></li>';
                  }

                  if ($end < $total_pages) {
                      if ($end < $total_pages - 1) echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                      echo '<li class="page-item"><a class="page-link" href="?page='.$total_pages.$filter_query.'">'.$total_pages.'</a></li>';
                  }
                  ?>

                  <!-- Next Button -->
                  <?php if($page < $total_pages): ?>
                    <li class="page-item">
                      <a class="page-link" href="?page=<?php echo $page+1 . $filter_query; ?>">Next</a>
                    </li>
                  <?php endif; ?>
                </ul>
              </nav>
            </div>

            <!-- TOTAL BALANCE DISPLAY -->
            <div class="container overflow-hidden mt-3">
              <div class="row">
                <div class="col-12">
                  <div class="p-3 border bg-light text-center h5">
                    <?php if($is_filtered): ?>
                      Filtered Balance: ₹<?php echo number_format($totaloldbalance, 2); ?>
                    <?php else: ?>
                      Total Current Balance: ₹<?php echo number_format($current_balance, 2); ?>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include('footer.php'); ?>

  <script>
    $(document).ready(function(){
      // Records per page change
      $('#recordsPerPage').change(function(){
        var records = $(this).val();
        window.location.href = '<?php echo $_SERVER['PHP_SELF']; ?>?page=1&records=' + records;
      });

      // Enable/disable filter button based on date inputs
      $('input[name="date1"], input[name="date2"]').change(function(){
        var date1 = $('input[name="date1"]').val();
        var date2 = $('input[name="date2"]').val();
        
        if(date1 && date2) {
          $('button[name="btn"]').prop('disabled', false);
        } else {
          $('button[name="btn"]').prop('disabled', true);
        }
      });
    });
  </script>

</body>
</html>