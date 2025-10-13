<?php
session_start();
require_once('config/connection.php');

if(!isset($_SESSION['id'])) {
    header('Location:index.php');
    exit();
}

// ✅ Delete Record Code
if(isset($_GET['del'])) {
    $dell_id = $_GET['del'];
    $dell = "DELETE FROM staff WHERE id='$dell_id'";
    if(mysqli_query($con, $dell)) {
        echo "<script>alert('Staff Deleted Successfully');window.location='staff.php';</script>";
    } else {
        echo "<script>alert('Failed to Delete Staff');</script>";
    }
}

// ✅ Pagination setup
$records_per_page = 25; // 25 records per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;
$offset = ($page - 1) * $records_per_page;

// ✅ Count total records
$total_query = "SELECT COUNT(*) AS total FROM `staff` WHERE `status`=1";
$total_result = mysqli_query($con, $total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_records = $total_row['total'];
$total_pages = ceil($total_records / $records_per_page);

// ✅ Fetch limited data for current page
$sql = "SELECT * FROM `staff` WHERE `status`=1 ORDER BY id DESC LIMIT $offset, $records_per_page";
$run = mysqli_query($con, $sql);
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

    <div class="text-center"><h3>View Staff</h3></div>
    <div class="site-main-design full-show">

        <div class="input-group mb-4 mt-2">
            <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse"
               class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none">
               <i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>
            <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse"
               class="border rounded-0 p-1 text-decoration-none d-lg-none">
               <i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle table-striped">
                        <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if(mysqli_num_rows($run) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($run)): ?>
                                <tr id="<?php echo $row['id']; ?>">
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($row['date']); ?></td>
                                    <td>
                                        <a class="text-danger remove"><i class="bi bi-trash-fill"></i></a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center">No Records Found</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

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
    </div>
  </div>

<script type="text/javascript">
    // ✅ Delete with AJAX
    $(".remove").click(function(){
        var id = $(this).closest("tr").attr("id");

        if(confirm('Are you sure to remove this record?')) {
            $.ajax({
                url: 'delete_staff.php',
                type: 'GET',
                data: {id: id},
                success: function() {
                    $("#" + id).remove();
                    alert("Record removed successfully");
                    location.reload(true);
                },
                error: function() {
                    alert('Something went wrong');
                }
            });
        }
    });
</script>

<?php include('footer.php'); ?>
</body>
</html>
