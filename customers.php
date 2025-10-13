<?php
session_start();
require_once('config/connection.php');

if (!isset($_SESSION['id'])) {
  header('Location:index.php');
  exit;
}

// Pagination setup
$records_per_page = 25;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $records_per_page;

$total = 0;
$filter_condition = "`status`=1";

if (isset($_POST['btn'])) {
  $date1 = $_POST['date1'];
  $date2 = $_POST['date2'];
  $filter_condition .= " AND `date` BETWEEN '$date1' AND '$date2'";
}

// Count total records for pagination
$count_sql = "SELECT COUNT(*) AS total FROM `customers` WHERE $filter_condition";
$count_result = mysqli_query($con, $count_sql);
$total_records = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_records / $records_per_page);

// Fetch limited records
$sql = "SELECT * FROM `customers` WHERE $filter_condition ORDER BY cid DESC LIMIT $offset, $records_per_page";
$run = mysqli_query($con, $sql);

// Delete Customer
if (isset($_GET['del'])) {
  $dell_id = $_GET['del'];
  $dell = "DELETE FROM customers WHERE id='$dell_id'";
  if (mysqli_query($con, $dell)) {
    echo "<script>alert('Customer Deleted Successfully');</script>";
  } else {
    echo "<script>alert('Fail to Delete Customer');</script>";
  }
}
?>

<!doctype html>
<html lang="en" class="light-theme">
<?php require_once('header.php'); ?>
<style>
.dataTables_paginate,
.dataTables_info {
  display: none !important;
}
</style>
<body>
  <div class="wrapper">
    <?php include('sidebar/sidebar.php'); ?>
    <div class="text-center"><h3>View Customers</h3></div>

    <div class="site-main-design full-show">
      <div class="input-group mb-4 mt-2">
        <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse"
           class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none">
           <i class="bi bi-list bi-lg py-2 p-1"></i> Menu
        </a>
        <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse"
           class="border rounded-0 p-1 text-decoration-none d-lg-none">
           <i class="bi bi-list bi-lg py-2 p-1"></i> Menu
        </a>
      </div>

      <!-- Date Filter Form -->
      <form class="row g-4" method="POST">
        <div class="col-auto">
          <label>Date-From</label>
          <input type="date" required name="date1" id="date1" class="form-control">
        </div>
        <div class="col-auto">
          <label>Date-To</label>
          <input type="date" required name="date2" id="date2" class="form-control">
        </div>
        <div class="col-auto">
          <button type="submit" id="btn" name="btn" class="btn btn-outline-dark mt-4">Filter Data</button>
        </div>
      </form>

      <div class="card mt-3">
        <p>
          <a href="all_customers_print.php" class="btn btn-primary">Print</a>
          <form action="customer_export.php" method="POST" style="display:inline-block;">
            <input type="submit" name="exp" class="btn btn-primary" value="Export">
          </form>
        </p>

        <div class="card-body">
          <div class="table-responsive">
            <table id="dataTable" class="table align-middle table-striped">
              <thead class="table-light">
                <tr>
                  <th>C-ID</th>
                  <th>Name</th>
                  <th>City</th>
                  <th>Balance</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody id="search_data">
                <?php
                while ($row = mysqli_fetch_assoc($run)) {
                  $total += $row['balance'];
                ?>
                  <tr id="<?php echo $row['cid']; ?>">
                    <td><?php echo $row['cid']; ?></td>
                    <td><?php echo $row['cname']; ?></td>
                    <td><?php echo $row['ccity']; ?></td>
                    <td><?php echo $row['balance']; ?></td>
                    <td>
                      <a href="update_customer.php?id=<?php echo $row['cid']; ?>" class="text-info">
                        <i class="bi bi-pencil-fill"></i>
                      </a>
                      <a class="text-danger remove"><i class="bi bi-trash-fill"></i></a>
                    </td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>

            <!-- ✅ Pagination -->
            <nav aria-label="Page navigation example">
              <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                  <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a>
                  </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                  <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                  </li>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                  <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a>
                  </li>
                <?php endif; ?>
              </ul>
            </nav>
          </div>

          <div class="text-center mt-3">
            <span class="bg-light p-2 h4">Total: <?php echo $total; ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include('footer.php'); ?>

  <!-- AJAX Delete -->
  <script type="text/javascript">
    $(".remove").click(function(){
      var id = $(this).parents("tr").attr("id");
      if(confirm('Are you sure to remove this record ?')) {
        $.ajax({
          url: 'delete_customer.php',
          type: 'GET',
          data: {id: id},
          error: function() {
            alert('Something went wrong');
          },
          success: function(data) {
            $("#" + id).remove();
            alert("Record removed successfully");
            location.reload(true);
          }
        });
      }
    });
  </script>

  <!-- Disable Filter button until both dates selected -->
  <script>
    $(document).ready(function(){
      $('#btn').prop('disabled', true);
      $('#date1,#date2').change(function(){
        var val1 = $('#date1').val();
        var val2 = $('#date2').val();
        if(val1 == "" || val2 == ""){
          $('#btn').prop('disabled', true);
        } else {
          $('#btn').prop('disabled', false);
        }
      });
    });
  </script>
</body>
</html>
