<?php

 session_start();

 require_once('config/connection.php');
 $totaloldbalance=$totalpayments=$totalnewbalance=0;
 if(!isset($_SESSION['id']))

 {

   header('Location:index.php');

 }

 //FETCH COMPANY NAME FROM COMPANY TABLE

$fetch_customers=mysqli_query($con,"SELECT DISTINCT customer_name,id,total_balance FROM `customer_payments_details` WHERE `status`=1");


$query_cus=mysqli_query($con,"SELECT SUM(balance) AS `current_balance` FROM customers WHERE `status`=1");
$fetch_blc=mysqli_fetch_assoc($query_cus);
$current_balance=$fetch_blc['current_balance'];
 

// 🟢 PAGINATION CONFIGURATION
$records_per_page = 25; // adjust how many rows per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $records_per_page;

// total records
$total_records_query = mysqli_query($con, "SELECT COUNT(DISTINCT customer_id) AS total FROM customer_payments_details WHERE status=1");
$total_records = mysqli_fetch_assoc($total_records_query)['total'];
$total_pages = ceil($total_records / $records_per_page);

// fetch paginated data
$sql = "SELECT DISTINCT customer_id, customer_name, total_balance 
        FROM customer_payments_details 
        WHERE status=1 
        LIMIT $offset, $records_per_page";
$run = mysqli_query($con, $sql);




// PRODUCTS DELETE CODE

  if(isset($_GET['del']))

  {

    $dell_id=$_GET['del'];

    $dell="DELETE  FROM purchase WHERE id='$dell_id'";

    if(mysqli_query($con,$dell))

    {

        echo "

        <script>alert('Purchase Deleted Successfully')</script>

        ";

    }else{

        echo "

        <script>alert('Fail to Delete Purhase')</script>

        ";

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
 <div class="text-center"><h3>Customer Ledger Reports</h3></div>
      <div class="site-main-design full-show">
      <div class="input-group mb-4 mt-2"> <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>
          <!-- <input type="text" class="form-control rounded-0 border-0" placeholder="Search For Client"> -->
           <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>

      
​

        <div class="card">

           



      

          <!-- <div class="card-header py-3">
            <form action="">
            <a href="generate_customers_ledger_pdf_all.php" class="btn form-btn" >Generate Pdf</a>

            </form>
          

          </div>
         -->

          <div class="card-body">
            <p>

             <a href="all_customer_ledger_print.php" class="btn btn-primary">Print</a>

            </p>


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
                  $sno=1;
                         while($row=mysqli_fetch_assoc($run))

                   {
                    $totaloldbalance=$totaloldbalance+$row['total_balance'];
                   

                    
                   






                    ?>

                      <tr id="<?php echo $row['customer_id'];?>">

                        <td><?php echo $sno++?></td>

                        
                        <td><?php echo $row['customer_name'];?></td>

                        
                        <td><?php echo $row['total_balance'];?></td>
                        <td>
                          <a class="btn btn-primary" href="view_customer_ledger_reports.php?id=<?php echo $row['customer_id'];?>">View</a>
                       <a href="print_customer_ledger_reports.php?id=<?php echo $row['customer_id']; ?>" class="btn btn-primary">Print</a>
                          <!-- <a href="customer_ledger_pdf.php?id=<?php echo $row['customer_id'];?>"><i class="fa-solid fa-file-pdf text-danger"></i></a> -->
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
   
    <div class="col-3">
      <div class="p-3 border bg-light">Total Balance <?php echo $current_balance; ?></div>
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
                var customer_name=$('#customer_name').val();
                if(customer_name == "")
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

      