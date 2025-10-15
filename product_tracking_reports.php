<?php
session_start();
require_once('config/connection.php');

if(!isset($_SESSION['id'])) {
    header('Location:index.php');
    exit;
}

// Handle GET parameters for filters (when pagination is used)
if(isset($_GET['filter_type'])) {
    if($_GET['filter_type'] == 'date' && isset($_GET['date1']) && isset($_GET['date2'])) {
        $_POST['date1'] = $_GET['date1'];
        $_POST['date2'] = $_GET['date2'];
        $_POST['btn'] = true;
    } elseif($_GET['filter_type'] == 'product') {
        if(isset($_GET['product'])) $_POST['product'] = $_GET['product'];
        if(isset($_GET['company'])) $_POST['company'] = $_GET['company'];
        $_POST['compbtn'] = true;
    }
}

//==========================FETCH PRODUCT================================
$product_fetch = mysqli_query($con, "SELECT DISTINCT pname FROM products");
//==========================FETCH COMPANY================================
$company_fetch = mysqli_query($con, "SELECT DISTINCT cname FROM companies");

// =================== PAGINATION CONFIG ===================
$records_per_page = 25;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $records_per_page;

// =================== FILTER LOGIC ===================
$where_conditions = [];
$is_filtered = false;

// Date filter
if(isset($_POST['btn'])) {
    $date1 = $_POST['date1'];
    $date2 = $_POST['date2'];
    if(!empty($date1) && !empty($date2)) {
        $where_conditions[] = "purchase.date BETWEEN '$date1' AND '$date2'";
        $is_filtered = true;
    }
}

// Product and Company filter
if(isset($_POST['compbtn'])) {
    $product = trim($_POST['product']);
    $company = trim($_POST['company']);
    
    if(!empty($product)) {
        $where_conditions[] = "purchase.pname = '$product'";
        $is_filtered = true;
    }
    
    if(!empty($company)) {
        $where_conditions[] = "purchase.company_name = '$company'";
        $is_filtered = true;
    }
}

// =================== BUILD QUERY ===================
$sql = "SELECT purchase.pname, purchase.color, purchase.size, purchase.qty AS purchase_qty,
        purchase.rate, purchase.date, purchase.company_name,
        sales.id AS sale_id, sales.cus_name, sales.qty AS sale_qty,
        sales.invoice, sales.date AS sale_date, sales.feets AS sale_feet
        FROM purchase
        LEFT JOIN sales ON purchase.productid = sales.pid";

$count_sql = "SELECT COUNT(*) AS total FROM purchase LEFT JOIN sales ON purchase.productid = sales.pid";

// Add WHERE conditions if any
if(!empty($where_conditions)) {
    $where_clause = " WHERE " . implode(" AND ", $where_conditions);
    $sql .= $where_clause;
    $count_sql .= $where_clause;
}

// Add pagination
$sql .= " LIMIT $records_per_page OFFSET $offset";

// =================== EXECUTE QUERIES ===================
$run = mysqli_query($con, $sql);

if($is_filtered) {
    $count_query = mysqli_query($con, $count_sql);
} else {
    $count_query = mysqli_query($con, "SELECT COUNT(*) AS total FROM purchase");
}

$total_rows = mysqli_fetch_assoc($count_query)['total'];
$total_pages = ceil($total_rows / $records_per_page);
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
    
    <div class="text-center"><h3>Product Tracking Reports</h3></div>

    <div class="site-main-design full-show">
      <div class="input-group mb-4 mt-2"> 
        <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none">
          <i class="bi bi-list bi-lg py-2 p-1"></i> Menu
        </a>
        <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none">
          <i class="bi bi-list bi-lg py-2 p-1"></i> Menu
        </a> 
      </div>
      
      <div class="row g-2">
        <div class="col-12 col-md-6">
          <span class="h3 mb-4 mt-2">Search By Date...</span>
          <form class="row g-4" method="POST">
            <div class="col-auto">
              <label>Date-From</label>
              <input type="date" required name="date1" id="date1" class="form-control" value="<?php echo isset($_POST['date1']) ? $_POST['date1'] : ''; ?>">
            </div>
            <div class="col-auto">
              <label>Date-To</label>
              <input type="date" required name="date2" id="date2" class="form-control" value="<?php echo isset($_POST['date2']) ? $_POST['date2'] : ''; ?>">
            </div>
            <div class="col-auto">
              <button type="submit" id="btn" name="btn" class="btn btn-outline-dark mt-4">Filter Data</button>
            </div>
          </form> 
        </div>
        
        <div class="col-12 col-md-6">
          <span class="h3 mb-4 mt-2">Search By Product Name...</span>
          <form class="row g-4" method="POST">
            <div class="col-auto">
              <label>Search By Product</label>
              <input type="text" autocomplete="off" list="browsers" name="product" id="product" class="form-control" value="<?php echo isset($_POST['product']) ? $_POST['product'] : ''; ?>">               
              <datalist id="browsers">
                <?php 
                while($rowprod = mysqli_fetch_assoc($product_fetch)): 
                ?>
                  <option value="<?php echo $rowprod['pname']; ?>">
                <?php endwhile; ?>
              </datalist>
            </div>
            <div class="col-auto">
              <label>Search By Company</label>
              <input type="text" autocomplete="off" list="browser" name="company" id="company" class="form-control" value="<?php echo isset($_POST['company']) ? $_POST['company'] : ''; ?>">               
              <datalist id="browser">
                <?php 
                while($rowcomp = mysqli_fetch_assoc($company_fetch)): 
                ?>
                  <option value="<?php echo $rowcomp['cname']; ?>">
                <?php endwhile; ?>
              </datalist>
            </div>
            <div class="col-auto">
              <button type="submit" id="compbtn" name="compbtn" class="btn btn-outline-dark mt-4">Filter Data</button>
            </div>
          </form> 
        </div>
      </div>

      <div class="card mt-4">
        <div class="card-body">
          <div class="table-responsive">
            <table id="dataTable" class="table align-middle table-striped">
              <thead class="table-light">
                <tr>
                  <th>Company</th>
                  <th>Product</th>
                  <th>Color</th>
                  <th>Size</th>
                  <th>Price</th>
                  <th>Purchase QTY</th>
                  <th>Date</th>
                  <th>Customer</th>
                  <th>Sale QTY</th>
                  <th>Size</th>
                  <th>Invoice</th>
                  <th>Date</th>
                </tr>
              </thead>
              <tbody id="search_data">
                <?php
                if($run && mysqli_num_rows($run) > 0) {
                    while($row = mysqli_fetch_assoc($run)) {
                        ?>
                        <tr>
                            <td><?php echo $row['company_name'];?></td>
                            <td><?php echo $row['pname'];?></td>
                            <td><?php echo $row['color'];?></td>
                            <td><?php echo $row['size'];?></td>
                            <td><?php echo $row['rate'];?></td>
                            <td><?php echo $row['purchase_qty'];?></td>
                            <td><?php echo $row['date'];?></td>
                            <td><?php echo $row['cus_name'];?></td>
                            <td><?php echo $row['sale_qty'];?></td>
                            <td><?php echo $row['sale_feet']; ?></td>
                            <td><?php echo $row['invoice'];?></td>
                            <td><?php echo $row['sale_date'];?></td>
                        </tr>
                        <?php
                    }
                } else {
                    ?>
                    <tr>
                        <td colspan="12" class="text-center">No records found</td>
                    </tr>
                    <?php
                }
                ?>
              </tbody>
            </table>
            
            <!-- PAGINATION LINKS -->
            <?php if($total_pages > 1): ?>
            <div class="d-flex justify-content-center mt-3">
              <nav aria-label="Page navigation example">
                <ul class="pagination pagination-sm">
                  <!-- Previous Button -->
                  <?php if($page > 1): ?>
                    <li class="page-item">
                      <?php
                      $prev_url = "?page=" . ($page-1);
                      if(isset($_POST['btn']) && !empty($_POST['date1']) && !empty($_POST['date2'])) {
                          $prev_url .= "&date1=" . $_POST['date1'] . "&date2=" . $_POST['date2'] . "&filter_type=date";
                      } 
                      if(isset($_POST['compbtn'])) {
                          if(!empty($_POST['product'])) $prev_url .= "&product=" . $_POST['product'];
                          if(!empty($_POST['company'])) $prev_url .= "&company=" . $_POST['company'];
                          $prev_url .= "&filter_type=product";
                      }
                      ?>
                      <a class="page-link" href="<?php echo $prev_url; ?>">Previous</a>
                    </li>
                  <?php endif; ?>

                  <!-- Page Numbers -->
                  <?php 
                  $range = 2;
                  $start = max(1, $page - $range);
                  $end = min($total_pages, $page + $range);

                  if ($start > 1) {
                      $url = "?page=1";
                      if(isset($_POST['btn']) && !empty($_POST['date1']) && !empty($_POST['date2'])) {
                          $url .= "&date1=" . $_POST['date1'] . "&date2=" . $_POST['date2'] . "&filter_type=date";
                      } 
                      if(isset($_POST['compbtn'])) {
                          if(!empty($_POST['product'])) $url .= "&product=" . $_POST['product'];
                          if(!empty($_POST['company'])) $url .= "&company=" . $_POST['company'];
                          $url .= "&filter_type=product";
                      }
                      echo '<li class="page-item"><a class="page-link" href="' . $url . '">1</a></li>';
                      if ($start > 2) echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                  }

                  for ($i = $start; $i <= $end; $i++) {
                      $active = ($i == $page) ? 'active' : '';
                      $url = "?page=$i";
                      if(isset($_POST['btn']) && !empty($_POST['date1']) && !empty($_POST['date2'])) {
                          $url .= "&date1=" . $_POST['date1'] . "&date2=" . $_POST['date2'] . "&filter_type=date";
                      } 
                      if(isset($_POST['compbtn'])) {
                          if(!empty($_POST['product'])) $url .= "&product=" . $_POST['product'];
                          if(!empty($_POST['company'])) $url .= "&company=" . $_POST['company'];
                          $url .= "&filter_type=product";
                      }
                      echo "<li class='page-item $active'><a class='page-link' href='$url'>$i</a></li>";
                  }

                  if ($end < $total_pages) {
                      if ($end < $total_pages - 1) echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                      $url = "?page=$total_pages";
                      if(isset($_POST['btn']) && !empty($_POST['date1']) && !empty($_POST['date2'])) {
                          $url .= "&date1=" . $_POST['date1'] . "&date2=" . $_POST['date2'] . "&filter_type=date";
                      } 
                      if(isset($_POST['compbtn'])) {
                          if(!empty($_POST['product'])) $url .= "&product=" . $_POST['product'];
                          if(!empty($_POST['company'])) $url .= "&company=" . $_POST['company'];
                          $url .= "&filter_type=product";
                      }
                      echo "<li class='page-item'><a class='page-link' href='$url'>$total_pages</a></li>";
                  }
                  ?>

                  <!-- Next Button -->
                  <?php if($page < $total_pages): ?>
                    <li class="page-item">
                      <?php
                      $next_url = "?page=" . ($page+1);
                      if(isset($_POST['btn']) && !empty($_POST['date1']) && !empty($_POST['date2'])) {
                          $next_url .= "&date1=" . $_POST['date1'] . "&date2=" . $_POST['date2'] . "&filter_type=date";
                      } 
                      if(isset($_POST['compbtn'])) {
                          if(!empty($_POST['product'])) $next_url .= "&product=" . $_POST['product'];
                          if(!empty($_POST['company'])) $next_url .= "&company=" . $_POST['company'];
                          $next_url .= "&filter_type=product";
                      }
                      ?>
                      <a class="page-link" href="<?php echo $next_url; ?>">Next</a>
                    </li>
                  <?php endif; ?>
                </ul>
              </nav>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
      
  <?php include('footer.php'); ?>

  <script type="text/javascript">
    $(document).ready(function(){
      // Enable/disable date filter button based on input
      $('#date1, #date2').change(function() {
        var val1 = $('#date1').val();
        var val2 = $('#date2').val();
        if(val1 == "" || val2 == "") {
          $('#btn').prop('disabled', true);
        } else {
          $('#btn').prop('disabled', false);
        }
      });

      // Initialize button state
      $('#date1, #date2').trigger('change');

      // Remove record functionality
      $(".remove").click(function(){
        var id = $(this).parents("tr").attr("id");
        if(confirm('Are you sure to remove this record ?')) {
          $.ajax({
            url: 'delete_product.php',
            type: 'GET',
            data: {id: id},
            error: function() {
              alert('Something is wrong');
            },
            success: function(data) {
              $("#"+id).remove();
              alert("Record removed successfully");  
              location.reload(true);
            }
          });
        }
      });

      // Search functionality
      $("#search").keyup(function(){
        var val= $("#search").val();
        alert(val);

        $.ajax({
          url:"product_search_ajax.php",
          method:"POST",
          data:{val:val},
          success:function(data) {
            $("#search_data").html(data);
          }
        });
      });
    });
  </script>
</body>
</html>