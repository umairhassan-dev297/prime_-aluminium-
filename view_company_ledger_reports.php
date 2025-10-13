<?php
session_start();
require_once('config/connection.php');
$totaloldbalance = $totalpayments = $totalnewbalance = 0;
$totalnb = 0;

if(!isset($_SESSION['id'])) {
    header('Location:index.php');
    exit;
}

// FETCH COMPANY NAME FROM COMPANY TABLE
$copmid = $_GET['id'] ?? 0;
$cname = mysqli_query($con, "SELECT DISTINCT `name` FROM company_payments WHERE cid='$copmid'");
$fetch_name = mysqli_fetch_assoc($cname);

$sql = "SELECT * FROM `company_payments` WHERE `status`=1 AND cid='$copmid'";
$run = mysqli_query($con, $sql);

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

// Initialize $row_balance with default values
$row_balance = ['newbalance' => 0];
$final_balance = 0;
?>

<!doctype html>
<html lang="en" class="light-theme">
<?php require_once('header.php');?>
<body>
  <!--start wrapper-->
  <div class="wrapper">

<?php 
include('sidebar/sidebar.php');
?>

      <div class="site-main-design full-show">
      <div class="input-group mb-4 mt-2"> <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>
           <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>
           <div class="container-fluid bg-light mt-3 mb-3">
                 <p><strong>Company Name:<?php echo htmlspecialchars($fetch_name['name'] ?? 'N/A'); ?></strong></p>
               </div>
        
      <div class="container">
          <form class="row g-4" method="POST">
                 <div class="col-auto">
                  <label>Date-From</label>
                  <input type="date" required autocomplete="off" name="date1" id="date1" class="form-control">
                </div>
               <div class="col-auto">
                <label>Date-To</label>
                <input type="date" required autocomplete="off" name="date2" id="date2" class="form-control">
               </div>
             <div class="col-auto">
              <button type="submit" id="btn" name="btn" class="btn btn-outline-dark mt-4">Filter Data</button>
             </div>
         </form>
          </div>

        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <table id="dataTable" class="table align-middle table-striped">
                  <thead class="table-light">
                   <tr>
                     <th>Date</th>
                     <th>Description</th>
                     <th>Stock Value</th>
                     <th>OldBalance</th>
                     <th>Payment</th>
                     <th>New Balance</th>
                   </tr>
                  </thead>
                  <tbody id="search_data">
                  <?php 
                  $sno = 1;
                  if(isset($_POST['btn'])) {
                    $date1 = $_POST['date1'];
                    $date2 = $_POST['date2'];
                    $company_name = $_POST['company_name'] ?? ''; ?>
                    <div class="form-center mt-3 mb-3">
                    <form action="company_ledger_reports_export_filter.php" method="post">
                        <h1 class="" style="color:#fff; font-family:sans-serif; font-size: 43px;">EXPORT Filter TO EXCEL <img src="./dist//icons/export.svg" alt="" style="width:38px;"></h1>
                        <input type="submit" name="filter_export" class="btn btn-primary" value="Export To Excel" style="padding: 9px; border-radius: 8px; border: 1px solid white; font-weight: 700;">
                        <input type="hidden" name="date1" value="<?php echo htmlspecialchars($date1); ?>">
                        <input type="hidden" name="date2" value="<?php echo htmlspecialchars($date2); ?>">
                        <input type="hidden" name="compid" value="<?php echo htmlspecialchars($copmid); ?>">
                    </form>
                    </div>

                   <?php
                    $slc = "SELECT * FROM company_payments WHERE `status`=1 AND `cid`='$copmid' AND `date` BETWEEN '$date1' AND '$date2'";
                    $query = mysqli_query($con, $slc);
                    
                    // Reset totals for filtered data
                    $totaloldbalance = $totalpayments = $totalnb = 0;
                    
                    if($query && mysqli_num_rows($query) > 0) {
                        while($row_filter = mysqli_fetch_assoc($query)) {
                            $totaloldbalance += $row_filter['balance'] ?? 0;
                            $totalpayments += $row_filter['newpayment'] ?? 0;
                            $totalnb += $row_filter['newbalance'] ?? 0;
                            ?>
                            <tr id="<?php echo $row_filter['id']; ?>">
                                <td><?php echo htmlspecialchars($row_filter['date'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row_filter['description'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row_filter['stock_value'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row_filter['balance'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row_filter['newpayment'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row_filter['newbalance'] ?? ''); ?></td>
                            </tr>
                        <?php }
                    } else {
                        echo '<tr><td colspan="6" class="text-center">No records found for the selected date range</td></tr>';
                    }
                    
                    // FIX: Check if balance query returns results
                    $fetch_balance = mysqli_query($con, "SELECT newbalance FROM `company_payments` WHERE `status`=1 AND cid='$copmid' AND `date` BETWEEN '$date1' AND '$date2' ORDER BY id DESC LIMIT 1");
                    if($fetch_balance && mysqli_num_rows($fetch_balance) > 0) {
                        $row_balance = mysqli_fetch_assoc($fetch_balance);
                        $final_balance = $row_balance['newbalance'] ?? 0;
                    } else {
                        $final_balance = 0;
                    }
                    
                  } else { ?>
                    <div class="form-center mt-3 mb-3">
                        <form action="company_ledger_reports_export.php" method="POST">
                            <input type="hidden" name="compid" value="<?php echo htmlspecialchars($copmid); ?>">
                            <input type="submit" name="export" id="export" class="btn btn-primary" value="Export All To Excel" style="padding: 9px; border-radius: 8px; border: 1px solid white; font-weight: 700;">
                        </form>
                    </div>
                 
                  <?php
                    // Reset totals for all data
                    $totaloldbalance = $totalpayments = $totalnb = 0;
                    
                    if($run && mysqli_num_rows($run) > 0) {
                        while($row = mysqli_fetch_assoc($run)) {
                            $totaloldbalance += $row['balance'] ?? 0;
                            $totalpayments += $row['newpayment'] ?? 0;
                            $totalnb += $row['newbalance'] ?? 0;
                            ?>
                            <tr id="<?php echo $row['id']; ?>">
                                <td><?php echo htmlspecialchars($row['date'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row['description'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row['stock_value'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row['balance'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row['newpayment'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row['newbalance'] ?? ''); ?></td>
                            </tr>
                        <?php }
                    } else {
                        echo '<tr><td colspan="6" class="text-center">No records found</td></tr>';
                    }
                    
                    // FIX: Check if balance query returns results for all data
                    $fetch_balance = mysqli_query($con, "SELECT newbalance FROM `company_payments` WHERE `status`=1 AND cid='$copmid' ORDER BY id DESC LIMIT 1");
                    if($fetch_balance && mysqli_num_rows($fetch_balance) > 0) {
                        $row_balance = mysqli_fetch_assoc($fetch_balance);
                        $final_balance = $row_balance['newbalance'] ?? 0;
                    } else {
                        $final_balance = 0;
                    }
                  }
                  ?>
            </tbody>
         </table>
            </div>
            
            <!-- FIX: Display final balance safely -->
            <div class="container overflow-hidden">
                <div class="row gy-5 h5">
                    <div class="col-4">
                        <div class="p-3 border bg-light">Old Balance: <?php echo $totaloldbalance; ?></div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 border bg-light">Payments: <?php echo $totalpayments; ?></div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 border bg-light">New Balance: <?php echo $final_balance; ?></div>
                    </div>
                </div>
            </div>
        </div>
        </div>
        </div>
        </div>
      
        <?php include('footer.php');?>

    <script type="text/javascript">
        // Your existing JavaScript code
    </script>

    <script>
        $(document).ready(function(){
            $('#btn').click(function(){
                var company_name = $('#company_name').val();
                if(company_name == "") {
                    alert("Please Select a Customer Name...");
                    return false;
                }
            });
        });
    </script>
</body>
</html>