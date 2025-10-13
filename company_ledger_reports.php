<?php
session_start();
require_once('config/connection.php');

$totaloldbalance = $totalpayments = $totalnewbalance = 0;

if(!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit;
}

// FETCH COMPANY NAME FROM COMPANY TABLE
$fetch_customers = mysqli_query($con, "SELECT DISTINCT `name` FROM `company_payments` WHERE `status`=1");

$query_comp = mysqli_query($con, "SELECT SUM(advance) AS current_balance FROM companies WHERE status=1");
$fetch_blc = $query_comp ? mysqli_fetch_assoc($query_comp) : null;
$current_balance = $fetch_blc['current_balance'] ?? 0;


// ✅ PAGINATION SETUP
$records_per_page = 25;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;
$offset = ($page - 1) * $records_per_page;

// ✅ FILTER VARIABLES
$date1 = $date2 = '';
$is_filtered = false;
$where_condition = "WHERE `status`=1";

// ✅ Handle Filter (Date Range)
if(isset($_POST['btn'])) {
    $date1 = mysqli_real_escape_string($con, $_POST['date1']);
    $date2 = mysqli_real_escape_string($con, $_POST['date2']);
    $is_filtered = true;
    
    // Add date filter to where condition
    $where_condition .= " AND `date` BETWEEN '$date1' AND '$date2'";
}

// ✅ Count total records WITH FILTER
$count_sql = "SELECT COUNT(*) AS total FROM `company_payments_details` $where_condition";
$count_result = mysqli_query($con, $count_sql);
$total_row = mysqli_fetch_assoc($count_result);
$total_records = $total_row['total'];
$total_pages = ceil($total_records / $records_per_page);

// ✅ Fetch records WITH FILTER and pagination
$sql = "SELECT * FROM `company_payments_details` $where_condition ORDER BY id DESC LIMIT $offset, $records_per_page";
$run = mysqli_query($con, $sql);

// Calculate total balance
$totaloldbalance = 0;
if($run && mysqli_num_rows($run) > 0) {
    while($row = mysqli_fetch_assoc($run)) {
        $totaloldbalance += $row['total_balance'] ?? 0;
    }
    // Reset pointer for display
    mysqli_data_seek($run, 0);
}

// ✅ DELETE Function
if(isset($_GET['del'])){
    $dell_id = mysqli_real_escape_string($con, $_GET['del']);
    $dell = "DELETE FROM purchase WHERE id='$dell_id'";
    if(mysqli_query($con, $dell)){
        echo "<script>alert('Purchase Deleted Successfully')</script>";
        echo "<script>window.location.href='".$_SERVER['PHP_SELF']."'</script>";
    } else {
        echo "<script>alert('Fail to Delete Purchase')</script>";
    }
}
?>


  



<!doctype html>

<html lang="en" class="light-theme">

​
<?php require_once('header.php');?>

​
<style>
.dataTables_paginate,
.dataTables_info {
  display: none !important;
}
</style>
<body>

  <!--start wrapper-->
  <div class="wrapper">

<?php 

include('sidebar/sidebar.php');



?>
 <div class="text-center"><h3>Company Ledger Reports</h3></div>
      <div class="site-main-design full-show">
      <div class="input-group mb-4 mt-2"> <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>
          <!-- <input type="text" class="form-control rounded-0 border-0" placeholder="Search For Client"> -->
           <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>




​

        <div class="card">

           



      

          <!-- <div class="card-header py-3">

          

          </div> -->
        

          <div class="card-body">

            <p>

             <a href="over_company_ledger_print.php" class="btn btn-primary">Print</a>

            </p>

            <div class="table-responsive">

              <table id="dataTable" class="table align-middle table-striped">

                

                  <thead class="table-light">

                   <tr>

                     <th>Sr no</th>

                     

                     <th>Company Name</th>
                     <th>Total Balance </th>
                   
                     <th>Action</th>

             

                   </tr>

                  </thead>
                  <tbody id="search_data">
                  

                  <?php 
                  $sno=1;
               
                 
                 

                   while($row=mysqli_fetch_assoc($run))

                   {
                    $totaloldbalance=$totaloldbalance+$row['total_balance'];
                   

                    
                   






                    ?>

                      <tr id="<?php echo $row['id'];?>">

                        <td><?php echo $sno++?></td>

                        
                        <td><?php echo $row['company_name'];?></td>

                        
                        <td><?php echo $row['total_balance'];?></td>
               


                      

                       <td>
    <a href="view_company_ledger_reports.php?id=<?php echo $row['company_id']; ?>">
        <i class="fa-solid fa-eye text-danger"></i>
    </a>

    <a href="company_ledger_reports_print.php?id=<?php echo $row['company_id']; ?>">
        <i class="fa-solid fa-print text-primary"></i>
    </a>
</td>


                       
                       

                        

                        
                       <!-- <td> -->

                          <!-- <a  href="update_product.php?upd=" id="click"   class="text-info"><i class="bi bi-pencil-fill"></i></a>  -->

                          <!-- <a type="button" class="text-danger remove" ><i class="bi bi-trash-fill"></i></a>
                          <a href="viewpurchases.php?id=<?php echo $row['pcode'];?>"><i class="fa-solid fa-eye"></i></a> -->

                       <!-- </td> -->

                     </tr>



                   <?php }

              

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
            <div class="container overflow-hidden">
  <div class="row gy-5 h5">

      <div class="p-3 border bg-light"
      >Total Balance <?php echo $current_balance; ?></div>
    </div>
  
  </div>
</div>
        </div>

        </div>

        </div>

        </div>

      
        <?php include('footer.php');?>

    <script type="text/javascript">
    // $(".remove").click(function(){
    //     var id = $(this).parents("tr").attr("id");
    //     // alert(id);


    //     if(confirm('Are you sure to remove this record ?'))
    //     {
    //         $.ajax({
    //            url: 'delete_purchase_entry.php',
    //            type: 'GET',
    //            data: {id: id},
    //            error: function() {
    //               alert('Something is wrong');
    //            },
    //            success: function(data) {
    //                 $("#"+id).remove();
    //                 alert("Record removed successfully"); 
    //                 location.reload(true); 
    //            }
    //         });
    //     }
    // });


</script>

        <script>

     




            $(document).ready(function(){
              $('#btn').prop('disabled', true);
               $('#date1,#date2').change(function()
               {
                var $date1= $('#date1').val();
                var date2= $('#date2').val();
               
              
             if(date1 == "" || date2 == ""){
            
              $('#btn').prop('disabled', true);
             }else{
              $('#btn').prop('disabled', false);

             }

               });
               $('#btn').click(function(){
                var company_name=$('#company_name').val();
                if(company_name == "")
                {
                   alert("Please Select a Customer Name...");
                   return false;
                }

               });
            });

        //         $("#btn").click(function(){
        //             var date1=$("#date1").val();
        //             var date2=$("#date2").val();
        //             var cid=$("#cid").val();
        //             // alert(date1);alert(date2);alert(cid);

        //             $.ajax({
        //                 // url:"date_filter.php",
        //                 method:"POST",
        //                 data:{
        //                     date1:date1,
        //                     date2:date2,
        //                     cid:cid,
        //                  },
        //                  success:function(data)
        //                  {
        //                    $("#search_data").html(data);
        //                  }

        //             });

        //         });

        //     });

        // </script>

        </body>

        </html>

      