<?php
session_start();
require_once('config/connection.php');

$totaloldbalance = $totalpayments = $totalnewbalance = 0;

if(!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit;
}

// Check actual table structure first
$check_columns = mysqli_query($con, "SHOW COLUMNS FROM company_payments");
$has_company_id = false;
$has_name = false;
$has_date_column = false;
$date_column_name = 'date';

if($check_columns) {
    while($column = mysqli_fetch_assoc($check_columns)) {
        if($column['Field'] == 'company_id') $has_company_id = true;
        if($column['Field'] == 'name') $has_name = true;
        if($column['Field'] == 'payment_date' || $column['Field'] == 'date' || $column['Field'] == 'created_at') {
            $has_date_column = true;
            $date_column_name = $column['Field'];
        }
    }
}

// FETCH COMPANY NAME FROM COMPANY TABLE
if($has_name) {
    $fetch_customers = mysqli_query($con, "SELECT DISTINCT `name` FROM `company_payments` WHERE `status`=1");
} else {
    $fetch_customers = mysqli_query($con, "SELECT DISTINCT `company_name` FROM `company_payments_details` WHERE `status`=1");
}

$query_comp = mysqli_query($con, "SELECT SUM(advance) AS current_balance FROM companies WHERE status=1");
$fetch_blc = $query_comp ? mysqli_fetch_assoc($query_comp) : null;
$current_balance = $fetch_blc['current_balance'] ?? 0;

// ✅ PAGINATION SETUP
$records_per_page = 10;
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
    
    // Check if company_payments has date column
    if($has_date_column) {
        // Get companies that have payments in the date range - FIXED THE COLUMN NAME
        $company_ids_sql = "SELECT DISTINCT cid FROM company_payments WHERE $date_column_name BETWEEN '$date1' AND '$date2' AND status=1";
        $company_ids_result = mysqli_query($con, $company_ids_sql);
        
        $company_ids = [];
        if($company_ids_result && mysqli_num_rows($company_ids_result) > 0) {
            while($row = mysqli_fetch_assoc($company_ids_result)) {
                $company_ids[] = $row['company_id']; // FIXED: was 'cid', should be 'company_id'
            }
        }
        
        if(!empty($company_ids)) {
            $company_ids_str = implode(',', array_map('intval', $company_ids)); // Added intval for safety
            $where_condition .= " AND company_id IN ($company_ids_str)";
        } else {
            $where_condition .= " AND 1=0"; // No results if no companies found
        }
    } else {
        // If no date column in company_payments, filter by company_payments_details date
        $where_condition .= " AND created_date BETWEEN '$date1' AND '$date2'";
    }
}

// ✅ Count total records - ADDED ERROR HANDLING
$count_sql = "SELECT COUNT(*) AS total FROM `company_payments_details` $where_condition";
$count_result = mysqli_query($con, $count_sql);

if(!$count_result) {
    // If there's a SQL error, show a user-friendly message and use default values
    error_log("SQL Error: " . mysqli_error($con));
    $total_records = 0;
    $total_pages = 1;
} else {
    $total_row = mysqli_fetch_assoc($count_result);
    $total_records = $total_row['total'] ?? 0;
    $total_pages = ceil($total_records / $records_per_page);
}

// ✅ Fetch records with pagination - ADDED ERROR HANDLING
$sql = "SELECT * FROM `company_payments_details` $where_condition ORDER BY id DESC LIMIT $offset, $records_per_page";
$run = mysqli_query($con, $sql);

// Calculate total balance
$totaloldbalance = 0;
$records = [];
if($run && mysqli_num_rows($run) > 0) {
    while($row = mysqli_fetch_assoc($run)) {
        $totaloldbalance += $row['total_balance'] ?? 0;
        $records[] = $row;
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

    <div class="text-center"><h3>Company Ledger Reports</h3></div>
    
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
        <!-- DATE FILTER FORM -->
        <div class="card-header py-3">
          <form method="POST" action="">
            <div class="row align-items-end">
              <div class="col-md-2">
                <label class="form-label">Date-From</label>
                <input type="date" name="date1" class="form-control" value="<?php echo htmlspecialchars($date1); ?>">
              </div>
              <div class="col-md-2">
                <label class="form-label">Date-To</label>
                <input type="date" name="date2" class="form-control" value="<?php echo htmlspecialchars($date2); ?>">
              </div>
              <div class="col-md-3">
                <button type="submit" name="btn" class="btn btn-primary w-50">Filter Data</button>
              </div>
            </div>
          </form>
          
          <?php if($is_filtered): ?>
            <div class="mt-2 alert alert-info py-2">
              <small>Showing filtered records from <strong><?php echo htmlspecialchars($date1); ?></strong> to <strong><?php echo htmlspecialchars($date2); ?></strong> | 
              Total Records: <strong><?php echo $total_records; ?></strong></small>
            </div>
          <?php endif; ?>
        </div>

        <div class="card-body">
          <!-- ACTION BUTTONS -->
          <div class="row mb-3">
            <div class="col-md-6">
              <a href="over_company_ledger_print.php<?php echo $is_filtered ? '?date1='.urlencode($date1).'&date2='.urlencode($date2) : ''; ?>" class="btn btn-primary">
                Print
              </a>
              <button class="btn btn-primary" onclick="exportToExcel()">
                Export All To Excel
              </button>
            </div>
          </div>

          <div class="table-responsive">
            <table id="dataTable" class="table align-middle table-striped">
              <thead class="table-light">
                <tr>
                  <th>Sr no</th>
                  <th>Company Name</th>
                  <th>Total Balance</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody id="search_data">
                <?php 
                $sno = ($page - 1) * $records_per_page + 1;
                if(!empty($records)) {
                  foreach($records as $row) {
                ?>
                    <tr id="<?php echo $row['id'];?>">
                      <td><?php echo $sno++; ?></td>
                      <td><?php echo htmlspecialchars($row['company_name']); ?></td>
                      <td><?php echo number_format($row['total_balance'], 2); ?></td>
                      <td>
                        <a href="view_company_ledger_reports.php?id=<?php echo $row['company_id'].($is_filtered ? '&date1='.urlencode($date1).'&date2='.urlencode($date2) : ''); ?>" class="btn btn-sm btn-outline-danger">
                          <i class="fa-solid fa-eye"></i> View
                        </a>
                        <a href="company_ledger_reports_print.php?id=<?php echo $row['company_id'].($is_filtered ? '&date1='.urlencode($date1).'&date2='.urlencode($date2) : ''); ?>" class="btn btn-sm btn-outline-primary">
                          <i class="fa-solid fa-print"></i> Print
                        </a>
                      </td>
                    </tr>
                <?php 
                  }
                } else {
                ?>
                  <tr>
                    <td colspan="4" class="text-center">No records found</td>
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
              
              <?php if($total_pages > 1): ?>
              <nav aria-label="Page navigation example">
                <ul class="pagination pagination-sm">
                  <?php
                  // Create query string for filters
                  $filter_query = '';
                  if($is_filtered) {
                      $filter_query = '&date1='.urlencode($date1).'&date2='.urlencode($date2);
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
              <?php endif; ?>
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
    function changeRecordsPerPage(records) {
        const urlParams = new URLSearchParams(window.location.search);
        urlParams.set('records', records);
        urlParams.set('page', 1);
        window.location.href = '<?php echo $_SERVER['PHP_SELF']; ?>?' + urlParams.toString();
    }

    function exportToExcel() {
        const urlParams = new URLSearchParams(window.location.search);
        <?php if($is_filtered): ?>
            urlParams.set('date1', '<?php echo $date1; ?>');
            urlParams.set('date2', '<?php echo $date2; ?>');
        <?php endif; ?>
        window.location.href = 'export_company_ledger.php?' + urlParams.toString();
    }

    // Enable/disable filter button based on date inputs
    document.addEventListener('DOMContentLoaded', function() {
        const date1 = document.querySelector('input[name="date1"]');
        const date2 = document.querySelector('input[name="date2"]');
        const btn = document.querySelector('button[name="btn"]');

        function checkDates() {
            if(date1.value && date2.value) {
                btn.disabled = false;
            } else {
                btn.disabled = true;
            }
        }

        date1.addEventListener('change', checkDates);
        date2.addEventListener('change', checkDates);
        
        // Initial check
        checkDates();
    });
  </script>

</body>
</html>