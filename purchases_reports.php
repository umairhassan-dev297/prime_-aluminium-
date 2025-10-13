<?php
session_start();
require_once('config/connection.php');
$total = 0;

if (!isset($_SESSION['id'])) {
  header('Location:index.php');
  exit;
}

// ✅ Pagination Setup
$records_per_page = 25;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $records_per_page;

// ✅ Handle Filter (Date Range)
if (isset($_POST['btn'])) {
  $date1 = $_POST['date1'];
  $date2 = $_POST['date2'];

  $filter_sql = "SELECT * FROM purchase_details WHERE `status`=1 AND `date` BETWEEN '$date1' AND '$date2'";
  $run = mysqli_query($con, $filter_sql);

  $total_query = mysqli_query($con, "SELECT COUNT(*) AS total FROM purchase_details WHERE `status`=1 AND `date` BETWEEN '$date1' AND '$date2'");
} else {
  // ✅ Normal Query (Paginated)
  $total_query = mysqli_query($con, "SELECT COUNT(*) AS total FROM purchase_details WHERE `status`=1");
  $run = mysqli_query($con, "SELECT * FROM purchase_details WHERE `status`=1 ORDER BY id DESC LIMIT $records_per_page OFFSET $offset");
}

$total_records = mysqli_fetch_assoc($total_query)['total'];
$total_pages = ceil($total_records / $records_per_page);

// ✅ DELETE FUNCTIONALITY
if (isset($_GET['del'])) {
  $dell_id = $_GET['del'];
  $dell = "DELETE FROM purchase WHERE id='$dell_id'";
  if (mysqli_query($con, $dell)) {
    echo "<script>alert('Purchase Deleted Successfully')</script>";
  } else {
    echo "<script>alert('Failed to Delete Purchase')</script>";
  }
}
?>



<!doctype html>

<html lang="en" class="light-theme">

​
<?php require_once('header.php');?>

​<style>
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
 <div class="text-center"><h3>View Purchase Reports</h3></div>

      <div class="site-main-design full-show">
      <div class="input-group mb-4 mt-2"> <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>
          <!-- <input type="text" class="form-control rounded-0 border-0" placeholder="Search For Client"> -->
           <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>

        

​  <div class="container">
          <form class="row g-4" method="POST">
                 <div class="col-auto">
                  <label  >Date-From</label>
                  <input type="date" required  name="date1" id="date1" class="form-control" >
                </div>
               <div class="col-auto">
                <label >Date-To</label>
                <input type="date" required  name="date2" id="date2" class="form-control" >
               </div>
            
             <div class="col-auto">
              <button type="submit"id="btn" name="btn" class="btn btn-outline-dark mt-4">Filter Data</button>
             </div>
         </form>
          </div>

​

        <div class="card">

           



      

          <!-- <div class="card-header py-3">

          

          </div> -->
        

          <div class="card-body">

            <p>

             <a href="over_all_purchases_print.php" class="btn btn-primary">Print</a>

            </p>
            

            <div class="table-responsive">

              <table id="dataTable" class="table align-middle table-striped">

                

                  <thead class="table-light">

                   <tr>

                     <th>Sr no</th>

                     

                     <!-- <th>Companyid</th> -->
                     <th>invoice </th>
                     <th>Discount</th>
                     <!-- <th>Productid</th> -->
                     

                     <th>Others</th>

                     <th>Total amount</th>

                     <th>Date</th>
                     <th>Action</th>
             

                   </tr>

                  </thead>
                  <tbody id="search_data">
                  

                  <?php 
                  $sno=1;
                  if(isset($_POST['btn']))
                  {
                    
                    $date1=$_POST['date1'];
                   $date2=$_POST['date2']; ?>
                    <div class="form-center mt-3 mb-3" >
                    <form action="purchase_bill_export_filter.php" method="post">
                        <h1 class="" style="color:#fff ; font-family:sans-serif; font-size: 43px; " >EXPORT Filter TO EXCEL <img src="./dist//icons/export.svg" alt="" style="width:38px;" ></h1>
                                    <input type="submit" name="filter_export"  class="btn btn-primary" value="Export To Excel" style="padding: 9px; border-radius: 8px; border: 1px solid white; font-weight: 700;">
                                    <input type="hidden" name="date1" value="<?php echo $date1; ?>">
                                    <input type="hidden" name="date2" value="<?php echo $date2; ?>">

                                </form>
                                </div>


                   <?php
                //    $iddd=51;
                //    echo $cid=$_POST['cid'];
                    $slc="SELECT * FROM purchase_details WHERE `status`=1 AND `date` BETWEEN '$date1' AND '$date2'";
                    $query=mysqli_query($con,$slc);
                    while($row_filter=mysqli_fetch_assoc($query))
                    {
                        $total=$total+$row_filter['total_amount'];
                   
                        // print_r($row_filter);
                        
                        ?>
                       <tr id="<?php echo $row_filter['id'];?>">
             
             <td><?php echo $sno++?></td>
             
            
             
             <td><?php echo $row_filter['invoice_no'];?></td>
             <td><?php echo $row_filter['discount'];?></td>

               
             
             
             <td><?php echo $row_filter['others'];?></td>
             <td><?php echo $row_filter['total_amount'];?></td>
             <td><?php echo $row_filter['date'];?></td>
             <td><a class=" btn btn-outline-dark" href="view_purchases_reports.php?invoice_no=<?php echo $row_filter['invoice_no']; ?>">View<i class="fa-solid fa-eye text red"></i></a>
             <a href="print_purchase_invoice.php?id=<?php echo $row_filter['invoice_no'];?>" class="btn btn-primary">Print</a>

            </td>


            
             

             
             
            
             
             <!-- <td> -->
             
               <!-- <a  href="update_product.php?upd=" id="click"   class="text-info"><i class="bi bi-pencil-fill"></i></a>  -->
             
               <!-- <a class="text-danger remove" ><i class="bi bi-trash-fill"></i></a>
               <a href="viewpurchases.php?id=<?php echo $row_filter['pcode'];?>"><i class="fa-solid fa-eye"></i></a> -->

<!--              
             </td> -->
             
             </tr>
             
             
                    <?php }?>
                    <!-- <tr><td>Total Sale:<?php echo $t;?></td></tr> -->
             
             

                 <?php }else{?>
                  <div class="form-center mt-3 mb-3" >
        <form action="purchases_reports_export.php" method="post">
                        <input type="submit" name="export" id="export"  class="btn btn-primary" value="Export All To Excel" style="padding: 9px; border-radius: 8px; border: 1px solid white; font-weight: 700;">
                    </form>
                    </div>
                    <?php
                 

                   while($row=mysqli_fetch_assoc($run))

                   {
                    $total=$total+$row['total_amount'];

                    
                   






                    ?>

                      <tr id="<?php echo $row['id'];?>">

                        <td><?php echo $sno++?></td>

                        
                        <td><?php echo $row['invoice_no'];?></td>

                        
                        <td><?php echo $row['discount'];?></td>

                        <td><?php echo $row['others'];?></td>

                      

                        <td><?php echo $row['total_amount'];?></td>
                        <td><?php echo $row['date'];?></td>
                        <td>
                          <a class="btn btn-primary" href="view_purchases_reports.php?invoice_no=<?php echo $row['invoice_no'];?>">View<i class="fa-solid fa-eye text red"></i></a>
                      <a href="print_purchase_invoice.php?id=<?php echo $row['invoice_no'];?>" class="btn btn-primary">Print</a>
                      </td>

                 
                       
                       

                        

                        
                       <!-- <td> -->

                          <!-- <a  href="update_product.php?upd=" id="click"   class="text-info"><i class="bi bi-pencil-fill"></i></a>  -->

                          <!-- <a type="button" class="text-danger remove" ><i class="bi bi-trash-fill"></i></a>
                          <a href="viewpurchases.php?id=<?php echo $row['pcode'];?>"><i class="fa-solid fa-eye"></i></a> -->

                       <!-- </td> -->

                     </tr>



                   <?php }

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

            <div style="margin-left: 35%;" class=" col-5 border bg-light"><h3>Total Purchase:<?php echo $total; ?></h3></div>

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
            //   $('#btn').prop('disabled', true);
            //    $('#date1,#date2').change(function()
            //    {
            //     var val1= $('#date1').val();
            //     var val2= $('#date2').val();
              
            //  if(val1 == "" || val2 == ""){
            
            //   $('#btn').prop('disabled', true);
            //  }else{
            //   $('#btn').prop('disabled', false);

            //  }

            //    });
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

      