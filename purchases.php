<?php
session_start();
require_once('config/connection.php');

if(!isset($_SESSION['id'])) {
    header('Location:index.php');
    exit;
}

// Pagination variables
$records_per_page = 25;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max($page, 1); // Ensure page is at least 1
$offset = ($page - 1) * $records_per_page;

// Fetch total records count
$count_sql = "SELECT COUNT(*) as total FROM `purchase_entry` WHERE `status`=1";
$count_result = mysqli_query($con, $count_sql);
$total_records = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_records / $records_per_page);

// Fetch purchases data with pagination
$sql = "SELECT * FROM `purchase_entry` WHERE `status`=1 LIMIT $offset, $records_per_page";
$run = mysqli_query($con, $sql);

// Handle date filter with pagination
if(isset($_POST['btn'])) {
    $date1 = $_POST['date1'];
    $date2 = $_POST['date2'];
    $filter_applied = true;
    
    // Count filtered records
    $count_filter_sql = "SELECT COUNT(*) as total FROM purchase_entry WHERE `status`=1 AND `date` BETWEEN '$date1' AND '$date2'";
    $count_filter_result = mysqli_query($con, $count_filter_sql);
    $total_filtered_records = mysqli_fetch_assoc($count_filter_result)['total'];
    $total_filtered_pages = ceil($total_filtered_records / $records_per_page);
    
    // Fetch filtered data with pagination
    $filter_sql = "SELECT * FROM purchase_entry WHERE `status`=1 AND `date` BETWEEN '$date1' AND '$date2' LIMIT $offset, $records_per_page";
    $filter_run = mysqli_query($con, $filter_sql);
}

// Handle delete action
if(isset($_GET['del'])) {
    $dell_id = $_GET['del'];
    $dell = "DELETE FROM purchase_entry WHERE id='$dell_id'";
    if(mysqli_query($con, $dell)) {
        echo "<script>alert('Purchase Deleted Successfully')</script>";
    } else {
        echo "<script>alert('Fail to Delete Purchase')</script>";
    }
}
?>

<!doctype html>
<html lang="en" class="light-theme">
<head>
    <?php require_once('header.php'); ?>
</head>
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
    
    <main class="site-main-design full-show">
      <div class="text-center"><h3>View Purchases</h3></div>
      
      <div class="input-group mb-4 mt-2"> 
        <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none">
          <i class="bi bi-list bi-lg py-2 p-1"></i> Menu
        </a>
        <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none">
          <i class="bi bi-list bi-lg py-2 p-1"></i> Menu
        </a> 
      </div>

      <div class="container">
        <form class="row g-4" method="POST">
          <div class="col-auto">
            <label>Date-From</label>
            <input type="date" name="date1" id="date1" class="form-control">
          </div>
          <div class="col-auto">
            <label>Date-To</label>
            <input type="date" name="date2" id="date2" class="form-control">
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
                  <th>Sr no</th>
                  <th>ProductName</th>
                  <th>CompanyName</th>
                  <th>Color</th>
                  <th>Size</th>
                  <th>Rack</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody id="search_data">
                <?php 
                $sno = 1;
                if(isset($_POST['btn'])) {
                  $date1 = $_POST['date1'];
                  $date2 = $_POST['date2'];
                  
                  $slc = "SELECT * FROM purchase_entry WHERE `status`=1 AND `date` BETWEEN '$date1' AND '$date2'";
                  $query = mysqli_query($con, $slc);
                  
                  if(mysqli_num_rows($query) > 0) {
                    while($row_filter = mysqli_fetch_assoc($query)) {
                ?>
                      <tr id="<?php echo $row_filter['id']; ?>">
                        <td><?php echo $sno++; ?></td>
                        <td><?php echo $row_filter['pname']; ?></td>
                        <td><?php echo $row_filter['companyname']; ?></td>
                        <td><?php echo $row_filter['color']; ?></td>
                        <td><?php echo $row_filter['size']; ?></td>
                        <td><?php echo $row_filter['rack']; ?></td>
                        <td>
                          <a class="text-danger remove" href="#"><i class="bi bi-trash-fill"></i></a>
                          <a href="viewpurchases.php?id=<?php echo $row_filter['pcode']; ?>"><i class="fa-solid fa-eye"></i></a>
                        </td>
                      </tr>
                <?php 
                    }
                  } else {
                    echo "<tr><td colspan='7' class='text-center'>No records found for the selected date range</td></tr>";
                  }
                } else {
                  if(mysqli_num_rows($run) > 0) {
                    while($row = mysqli_fetch_assoc($run)) {
                ?>
                      <tr id="<?php echo $row['id']; ?>">
                        <td><?php echo $sno++; ?></td>
                        <td><?php echo $row['pname']; ?></td>
                        <td><?php echo $row['companyname']; ?></td>
                        <td><?php echo $row['color']; ?></td>
                        <td><?php echo $row['size']; ?></td>
                        <td><?php echo $row['rack']; ?></td>
                        <td>
                          <a class="text-danger remove" href="#"><i class="bi bi-trash-fill"></i></a>
                          <a href="viewpurchases.php?id=<?php echo $row['pcode']; ?>"><i class="fa-solid fa-eye"></i></a>
                        </td>
                      </tr>
                <?php 
                    }
                  } else {
                    echo "<tr><td colspan='7' class='text-center'>No purchase records found</td></tr>";
                  }
                }
                ?>
              </tbody>
            </table>
            <!-- PAGINATION LINKS -->
<div class="d-flex justify-content-center mt-3">
  <nav aria-label="Page navigation example">
    <ul class="pagination pagination-sm">
      <!-- Previous Button -->
      <?php if($page > 1): ?>
        <li class="page-item">
          <a class="page-link" href="?page=<?php echo $page-1; ?>">Previous</a>
        </li>
      <?php endif; ?>

      <!-- Dynamic Numbered Links -->
      <?php 
      $range = 3; // show 3 pages before & after current
      $start = max(1, $page - $range);
      $end = min($total_pages, $page + $range);

      if ($start > 1) {
          echo '<li class="page-item"><a class="page-link" href="?page=1">1</a></li>';
          if ($start > 2) echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
      }

      for ($i = $start; $i <= $end; $i++) {
          $active = ($i == $page) ? 'active' : '';
          echo "<li class='page-item $active'><a class='page-link' href='?page=$i'>$i</a></li>";
      }

      if ($end < $total_pages) {
          if ($end < $total_pages - 1) echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
          echo "<li class='page-item'><a class='page-link' href='?page=$total_pages'>$total_pages</a></li>";
      }
      ?>

      <!-- Next Button -->
      <?php if($page < $total_pages): ?>
        <li class="page-item">
          <a class="page-link" href="?page=<?php echo $page+1; ?>">Next</a>
        </li>
      <?php endif; ?>
    </ul>
  </nav>
</div>

          </div>
        </div>
      </div>
    </main>
  </div>

  <?php include('footer.php'); ?>

  <script type="text/javascript">
    $(document).ready(function(){
      // Enable/disable filter button based on date inputs
      $('#btn').prop('disabled', true);
      
      $('#date1, #date2').change(function() {
        var val1 = $('#date1').val();
        var val2 = $('#date2').val();
        
        if(val1 === "" || val2 === "") {
          $('#btn').prop('disabled', true);
        } else {
          $('#btn').prop('disabled', false);
        }
      });

      // Delete record functionality
      $(".remove").click(function(e){
        e.preventDefault();
        var id = $(this).parents("tr").attr("id");
        
        if(confirm('Are you sure to remove this record?')) {
          $.ajax({
            url: 'delete_purchase_entry.php',
            type: 'GET',
            data: {id: id},
            error: function() {
              alert('Something went wrong');
            },
            success: function(data) {
              $("#"+id).remove();
              alert("Record removed successfully");
              // Optionally reload the page
              // location.reload(true);
            }
          });
        }
      });

      // Date filter functionality
      $("#btn").click(function(e){
        // This is handled by form submission, so we don't need AJAX here
        // unless you want to prevent page refresh
        // e.preventDefault();
        
        // If you want AJAX filtering without page refresh, uncomment below:
        /*
        var date1 = $("#date1").val();
        var date2 = $("#date2").val();
        
        $.ajax({
          url: "date_filter.php",
          method: "POST",
          data: {
            date1: date1,
            date2: date2
          },
          success: function(data) {
            $("#search_data").html(data);
          }
        });
        */
      });
    });
  </script>
</body>
</html>