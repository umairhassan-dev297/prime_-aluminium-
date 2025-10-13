<?php

 session_start();

 require_once('config/connection.php');

 if(!isset($_SESSION['id']))

 {

   header('Location:index.php');

 }
 $t=0;
 $tamount2 = 0; 
$tothers2 = 0;  



 

//  $date=date('Y-m-d');

//  $ins=" UPDATE  `products` SET `date`='$date'";

//  mysqli_query($con,$ins);

 



 ///FETCH PRODUCTS DATA CODE


 $id=$_GET['id'];
// PAGINATION SETTINGS
$records_per_page = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $records_per_page;

// COUNT TOTAL RECORDS
$count_sql = "SELECT COUNT(*) as total FROM `sales` WHERE `cus_id`='$id' AND `status`=1";
$count_result = mysqli_query($con, $count_sql);
$total_records = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_records / $records_per_page);

// FETCH DATA FOR CURRENT PAGE
$sql = "SELECT * FROM `sales` WHERE `cus_id`='$id' AND `status`=1 LIMIT $offset, $records_per_page";
$run = mysqli_query($con, $sql);

// CUSTOMER LIST
$sql2 = "SELECT `cid`,`cname` FROM `customers` WHERE `status`=1";
$run2 = mysqli_query($con, $sql2);


  if(isset($_GET['del']))

  {

    $dell_id=$_GET['del'];

    $dell="DELETE  FROM sales WHERE id='$dell_id'";

    if(mysqli_query($con,$dell))

    {

        echo "

        <script>alert('Sales Deleted Successfully')</script>

        ";

    }else{

        echo "

        <script>alert('Fail to Delete Sale')</script>

        ";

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

      <div class="site-main-design full-show">
      <div class="input-group mb-4 mt-2"> <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>
          <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>


        

​

​  <div class="container">
          <form class="row g-4" method="POST">
                 <div class="col-auto">
                  <label  >Date-From</label>
                  <input type="date" required name="date1" id="date1" class="form-control"  value="email@example.com">
                </div>
               <div class="col-auto">
                <label >Date-To</label>
                <input type="date" required name="date2" id="date2" class="form-control" placeholder="Password">
               </div>
               <!-- <div class="col-auto">
                 
                   <input list="browsers" name="cid" id="cid" class="form-control mt-3">

                    <datalist id="browsers">
                        <?php
                         while($array=mysqli_fetch_assoc($run2))
                         {
                          print_r($array);
                          ?>
                         <option value="<?php echo $array['cid'];?>"><?php echo $array['cid'];?>/<?php echo $array['cname'];?></option>

                       <?php  }
                         ?>
                     
                      </datalist>
                </div> -->
             <div class="col-auto">
              <button type="submit"id="btn" name="btn" class="btn btn-outline-dark mt-4">Filter Data</button>
             </div>
         </form>
          </div>

        <div class="card">

           



      

          <!-- <div class="card-header py-3">

          

          </div> -->
        

          <div class="card-body">

            <!-- <p>

              <input type="search" class="form-control" placeholder="Filter Data" id="search">

            </p> -->

            <div class="table-responsive">

              <table id="dataTable" class="table align-middle table-striped">

                

                  <thead class="table-light">

                   <tr>

                     <th>Invoice</th>


                     <th>Customer Name</th>

                     <th>Product Name</th>

                     <th>color</th>

                     <th>size</th>

                     <th>Rack</th>
                     <th>Qty</th>
                     <th>Price</th>
                     <th>%age</th>
                     <th>Discount</th>
                     <th>Amount</th>
                     <th>Others</th>
                     <th>Net Amount</th>
                     <th>Date</th>

                     <th>Action</th>

                   </tr>

                  </thead>

                  <tbody id="search_data">
                  

                  <?php 
                  if(isset($_POST['btn']))
                  {
                   
                    $date1=$_POST['date1'];
                   $date2=$_POST['date2'];
                   $tamount=0;
                   $tothers=0;
                //    $iddd=51;
                //    echo $cid=$_POST['cid'];
                    $slc="SELECT * FROM sales WHERE cus_id='$id' AND `status`=1 AND `date` BETWEEN '$date1' AND '$date2'";
                    $query=mysqli_query($con,$slc);
                    while($row_filter=mysqli_fetch_assoc($query))
                    {
                      $amount=$row_filter['amount']+$row_filter['others'];
                      $tamount=$tamount+$row_filter['amount'];
                      $tothers=$tothers+$row_filter['others'];
                      $t=$tamount+$tothers;


                        // $t=$t+$row_filter['amount'];
                        // print_r($row_filter);
                        
                        ?>
                       <tr id="<?php echo $row_filter['id'];?>">
             
             <td><?php echo $row_filter['invoice'];?></td>
             
             
             <td><?php echo $row_filter['cus_name'];?></td>
             
             <td><?php echo $row_filter['pname'];?></td>
             
             <td><?php echo $row_filter['color'];?></td>
             <td><?php echo $row_filter['size'];?></td>
             <td><?php echo $row_filter['rack'];?></td>
             <td><?php echo $row_filter['qty'];?></td>
             <td><?php echo $row_filter['rate'];?></td>
             <td><?php echo $row_filter['age'];?></td>
             <td><?php echo round($row_filter['discount']);?></td>
             <td><?php echo round($row_filter['amount']);?></td>
             <td><?php echo round($row_filter['others']);?></td>
             <td><?php echo round($amount);?></td>
             
             
             <td><?php echo $row_filter['date'];?></td>
             
             <td>
             
               <!-- <a  href="update_product.php?upd=" id="click"   class="text-info"><i class="bi bi-pencil-fill"></i></a>  -->
             
               <a  class="text-danger remove" ><i class="bi bi-trash-fill"></i></a>
             
             </td>
             
             </tr>
             
             
                    <?php }?>
                    
             
             

                 <?php }else{
                

                   while($row=mysqli_fetch_assoc($run))

                   {
                    $amount2=$row['amount']+$row['others'];
                    $tamount2=$tamount2+$row['amount'];
                    $tothers2=$tothers2+$row['others'];
                    $t=$tamount2+$tothers2;

                    // $t=$t+$row['amount'];
                    ?>

                      <tr  id="<?php echo $row['id'];?>">

                        <td><?php echo $row['invoice'];?></td>


                        <td><?php echo $row['cus_name'];?></td>

                        <td><?php echo $row['pname'];?></td>

                        <td><?php echo $row['color'];?></td>
                        <td><?php echo $row['size'];?></td>
                        <td><?php echo $row['rack'];?></td>
                        <td><?php echo $row['qty'];?></td>
                        <td><?php echo $row['rate'];?></td>
                        <td><?php echo $row['age'];?></td>
                        <td><?php echo round($row['discount']);?></td>
                        <td><?php echo round($row['amount']);?></td>
                        <td><?php echo round($row['others']);?></td>
                        <td><?php echo round($amount2);?></td>
                        

                        <td><?php echo $row['date'];?></td>

                       <td>

                          <!-- <a  href="update_product.php?upd=" id="click"   class="text-info"><i class="bi bi-pencil-fill"></i></a>  -->

                          <a class="text-danger remove" ><i class="bi bi-trash-fill"></i></a>

                       </td>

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
         <h3 style="margin-left: 70%; margin-top:20px;" class="bg-light text-center p-2 border rounded">Total:<?php echo $t;?></h3>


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
               url: 'delete_sale.php',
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


</script>

    

        <script>
          

            // $(document).ready(function(){

            //   $("#search").keyup(function(){

            //     var val= $("#search").val();

            //     // alert(val);

            //     $.ajax({

            //       url:"sales_search_ajax.php",

            //       method:"POST",

            //       data:{val:val},

            //       success:function(data)

            //       {

            //           $("#search_data").html(data);

            //       }





            //     });



            //   });



            // });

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
                $("#btn").click(function(){
                    var date1=$("#date1").val();
                    var date2=$("#date2").val();
                    var cid=$("#cid").val();
                    // alert(date1);alert(date2);alert(cid);

                    $.ajax({
                        // url:"date_filter.php",
                        method:"POST",
                        data:{
                            date1:date1,
                            date2:date2,
                            cid:cid,
                         },
                         success:function(data)
                         {
                           $("#search_data").html(data);
                         }

                    });

                });

            });

        </script>

        </body>

        </html>

      