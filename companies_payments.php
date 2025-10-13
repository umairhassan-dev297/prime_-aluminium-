<?php
session_start();
require_once('config/connection.php');

if (!isset($_SESSION['id'])) {
    header('Location:index.php');
    exit;
}

$totalnewbalance = 0;
$totalpayments = 0;
$totaloldbalance = 0;

// ✅ Pagination setup
$records_per_page = 25;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $records_per_page;

// ✅ Count total records
$total_query = mysqli_query($con, "SELECT COUNT(*) as total FROM `company_payments` WHERE `status`=1");
$total_row = mysqli_fetch_assoc($total_query);
$total_records = $total_row['total'];
$total_pages = ceil($total_records / $records_per_page);

// ✅ Fetch paginated records
$sql = "SELECT * FROM `company_payments` WHERE `status`=1 ORDER BY id DESC LIMIT $offset, $records_per_page";
$run = mysqli_query($con, $sql);

// ✅ Delete record
if (isset($_GET['del'])) {
    $dell_id = $_GET['del'];
    $dell = "DELETE FROM `company_payments` WHERE id='$dell_id'";
    if (mysqli_query($con, $dell)) {
        echo "<script>alert('Company Record Deleted Successfully'); window.location='customers.php';</script>";
    } else {
        echo "<script>alert('Fail to Delete Company Record');</script>";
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
      <div class="text-center"><h3>View CashOut</h3></div>

      <div class="site-main-design full-show">
      <div class="input-group mb-4 mt-2"> <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>
          <!-- <input type="text" class="form-control rounded-0 border-0" placeholder="Search For Client"> -->
           <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>


      <form class="row g-4" method="POST">
                 <div class="col-auto">
                  <label  >Date-From</label>
                  <input type="date" required name="date1" id="date1" class="form-control"  value="email@example.com">
                </div>
               <div class="col-auto">
                <label >Date-To</label>
                <input type="date" required name="date2" id="date2" class="form-control" placeholder="Password">
               </div>
              
             <div class="col-auto">
              <button type="submit"id="btn" name="btn" class="btn btn-outline-dark mt-4">Filter Data</button>
             </div>
         </form>

​

​

        <div class="card">

           



      
        <!-- <p>

<input type="search" class="form-control" placeholder="Filter Data" id="search">

</p> -->
         

          <div class="card-body">

            <div class="table-responsive">

              <table id="dataTable" class="table align-middle table-striped">

             

                  <thead class="table-light">

                   <tr>

                     <th>C-id</th>

                     <th> Name</th>

                    
                     <th>Debit</th>
                     
                     <th>Credit</th>
                     <th>Balance</th>
                     <th>Description</th>
                    
                     

                    

                     <th>Date</th>

                     <th>Action</th>

                   </tr>

                  </thead>
                  <tbody id="search_data">
                  <?php 
                  if(isset($_POST['btn']))
                  {
                    $t=0;
                    $date1=$_POST['date1'];
                   $date2=$_POST['date2'];
                //    $iddd=51;
                //    echo $cid=$_POST['cid'];
                    $slc="SELECT * FROM `company_payments` WHERE `date` BETWEEN '$date1' AND '$date2'";
                    $query=mysqli_query($con,$slc);
                    while($row_filter=mysqli_fetch_assoc($query))
                    {
                       
                      $totaloldbalance=$totaloldbalance+$row_filter['balance'];
                      $totalpayments=$totalpayments+$row_filter['newpayment'];
                      $totalnewbalance=$totalnewbalance+$row_filter['newbalance'];
                        
                        ?>
                  <tr id="<?php echo $row_filter['id'];?>">

                       
                      <td><?php echo $row_filter['cid'];?></td>

                        <td><?php echo $row_filter['name'];?></td>

                        
                        <td><?php echo $row_filter['balance'];?></td>
                        <td><?php echo $row_filter['newpayment'];?></td>
                        <td><?php echo $row_filter['newbalance'];?></td>
                        <td><?php echo $row_filter['description'] ?></td>
                      



                       

                        <td><?php echo $row_filter['date'];?></td>

                       <td>

                          <a  href="update_companies_payments.php?id=<?php echo $row_filter['id'];?>" id="click"   class="text-info"><i class="bi bi-pencil-fill"></i></a> 

                          <a class="text-danger remove" ><i class="bi bi-trash-fill"></i></a>

                       </td>

                     </tr>


             
                    <?php }
                  
             
             

                  }else{
                    

                   while($row=mysqli_fetch_assoc($run))

                   {
                    $totaloldbalance=$totaloldbalance+$row['balance'];
                    $totalpayments=$totalpayments+$row['newpayment'];
                    $totalnewbalance=$totalnewbalance+$row['newbalance'];
                    ?>
   
                      <tr id="<?php echo $row['id'];?>">

                        <td><?php echo $row['cid'];?></td>

                        <td><?php echo $row['name'];?></td>

                        
                        <td><?php echo $row['balance'];?></td>
                        <td><?php echo $row['newpayment'];?></td>
                        <td><?php echo $row['newbalance'];?></td>
                        <td><?php echo $row['description'] ?></td>
                    



                       

                        <td><?php echo $row['date'];?></td>

                       <td>

                          <a  href="update_companies_payments.php?id=<?php echo $row['id'];?>" id="click"   class="text-info"><i class="bi bi-pencil-fill"></i></a> 

                          <a class="text-danger remove" ><i class="bi bi-trash-fill"></i></a>

                       </td>

                     </tr>



                      <?php } }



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
    </div>
  </div>  

         <div class="container overflow-hidden">
  <div class="row gy-5 h5">
    <div class="col-4">
      <div class="p-3 border bg-light">Old Balance:<?php echo $totaloldbalance; ?></div>
    </div>
    <div class="col-4">
      <div class="p-3 border bg-light">Payments <?php echo $totalpayments;  ?></div>
    </div>
    <div class="col-3">
      <div class="p-3 border bg-light">New Balance <?php echo $totalnewbalance; ?></div>
    </div>
  
  </div>
</div>

            </div>

        </div>

        </div>

        </div>

        </div>

      
        <?php include('footer.php');?>

  <script type="text/javascript">
    $(".remove").click(function(){
        var id = $(this).parents("tr").attr("id");
        // alert(id);


        if(confirm('Are you sure to remove this record ?'))
        {
            $.ajax({
               url: 'delete_companypayments.php',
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

    $(document).ready(function(){
    $('#btn').prop('disabled', true);
               $('#date1,#date2').change(function()
               {
                var val1= $('#date1').val();
                var val2= $('#date2').val();
              
             if(val1 == "" || val2 == ""){
            
              $('#btn').prop('disabled', true);
             }else{
              $('#btn').prop('disabled', false);

             }

               });

   });


</script>

          
        <script>

// $(document).ready(function(){

//   $("#search").keyup(function(){

//     var val= $("#search").val();

//     // alert(val);

//     $.ajax({

//       url:"customer_search_ajax.php",

//       method:"POST",

//       data:{val:val},

//       success:function(data)

//       {

//           $("#search_data").html(data);

//       }





//     });



//   });



// });

</script>
        </body>

        </html>

      