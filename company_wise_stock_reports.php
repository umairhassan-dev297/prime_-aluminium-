<?php

 session_start();

 require_once('config/connection.php');
 $total=0;
 if(!isset($_SESSION['id']))

 {

   header('Location:index.php');

 }

 //FETCH COMPANY NAME FROM COMPANY TABLE

$fetch_companies=mysqli_query($con,"SELECT DISTINCT `company_name` FROM `products` WHERE  `status`=1 AND `qty`>0");
// Pagination setup
$records_per_page = 25; // Number of records per page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $records_per_page;

// Filter logic
if (isset($_POST['btn'])) {
    $company_name = $_POST['company_name'];
    $filter_query = "WHERE `status`=1 AND `qty`>0 AND `company_name`='$company_name'";
} else {
    $filter_query = "WHERE `status`=1 AND `qty`>0";
}

// Count total records
$count_result = mysqli_query($con, "SELECT COUNT(*) as total FROM `products` $filter_query");
$total_records = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_records / $records_per_page);

// Main query with LIMIT for pagination
$sql = "SELECT * FROM `products` $filter_query ORDER BY pid DESC LIMIT $offset, $records_per_page";
$run = mysqli_query($con, $sql);



// PRODUCTS DELETE CODE

  if(isset($_GET['del']))

  {

    $dell_id=$_GET['del'];

    $dell="DELETE  FROM purchase WHERE id='$dell_id'";

    if(mysqli_query($con,$dell))

    {

        echo "

        <script>alert('Purchase Record Deleted Successfully')</script>

        ";

    }else{

        echo "

        <script>alert('Fail to Delete Purhase Record')</script>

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
 <div class="text-center"><h3>Company Wise Stock Reports</h3></div>
      <div class="site-main-design full-show">
      <div class="input-group mb-4 mt-2"> <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>
          <!-- <input type="text" class="form-control rounded-0 border-0" placeholder="Search For Client"> -->
           <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>

        

​  <div class="container">
          <form class="row g-4" method="POST">
                 <!-- <div class="col-auto">
                  <label  >Date-From</label>
                  <input type="date"  name="date1" id="date1" class="form-control"  value="email@example.com">
                </div>
               <div class="col-auto">
                <label >Date-To</label>
                <input type="date" autocomplete="off"  name="date2" id="date2" class="form-control" placeholder="Password">
               </div> -->
               <div class="col-auto">
               <label for="browser">Select Company Name</label>
                 <input class="form-control" autocomplete="off"  list="company_names" name="company_name" id="company_name">
                 <datalist id="company_names">
                    <?php
                       while($company_data=mysqli_fetch_assoc($fetch_companies))
                       { ?>
                       <option value="<?php echo $company_data['company_name'];?>"><?php echo $company_data['company_name'];?></option>

                      <?php }
                    ?>

                 </datalist>


                    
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

            <!-- <p>

              <input type="search" class="form-control" placeholder="Filter Data" id="search">

            </p> -->

            <div class="table-responsive">

              <table id="dataTable" class="table align-middle table-striped">

                

                  <thead class="table-light">

                   <tr>

                     <th>Sr no</th>

                     

                     <th>Product Name</th>
                     <th>Size </th>
                     <th>color</th>
                     <th>Rack</th>
                     <!-- <th>Productid</th> -->
                     <th>Stock Available</th>
                     <th>Stock Value</th>
                     <!-- <th>Date</th> -->
             

                   </tr>

                  </thead>
                  <tbody id="search_data">
                  

                  <?php 
                  $sno=1;
                  if(isset($_POST['btn']))
                  {
                    $company_name=$_POST['company_name'];
                    ?>                  <div class="form-center" >
                    <form action="company_wise_stock_export_filter.php" method="post">
                        <h1 class="" style="color:#fff ; font-family:sans-serif; font-size: 43px; " >EXPORT Filter TO EXCEL <img src="./dist//icons/export.svg" alt="" style="width:38px;" ></h1>
                                    <input type="submit" name="filter_export"  class="btn btn-primary" value="Export To Excel" style="padding: 9px; border-radius: 8px; border: 1px solid white; font-weight: 700;">
                                    <input type="hidden" name="comp_name" value="<?php echo $company_name; ?>">
                                </form>
                                </div>
                              
                                  <a class="btn btn-primary" href="print_company_stock.php?name=<?php echo  $company_name; ?>">Print</a>
                            
                                 
                              
                              
                                <?php
                
                   
                //    $iddd=51;
                //    echo $cid=$_POST['cid'];
                    $slc="SELECT * FROM products WHERE `status`=1 AND `qty`>0 AND company_name='$company_name' ";
                    $query=mysqli_query($con,$slc);
                    while($row_filter=mysqli_fetch_assoc($query))
                    {
                        $total=$total+$row_filter['qty'];
                        $stockval=$row_filter['qty']*$row_filter['size']*$row_filter['pprice'];
                        $total=$total+$stockval;
                        // print_r($row_filter);
                        
                        ?>
         
        </div>
​
                       <tr id="<?php echo $row_filter['pid'];?>">
             
             <td><?php echo $sno++?></td>
             
            
             
             <td><?php echo $row_filter['pname'];?></td>
             <td><?php echo $row_filter['size'];?></td>
             <td><?php echo $row_filter['color'];?></td>


               
             
             
             <td><?php echo $row_filter['rack'];?></td>
             <td><?php echo $row_filter['qty'];?></td>
             <td><?php echo $stockval;?></td>


            
             

             
             
            
             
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
                    <form action="company_wise_stock_export.php" method="post">
                        <input type="submit" name="export" id="export"  class="btn btn-primary" value="Export All To Excel" style="padding: 9px; border-radius: 8px; border: 1px solid white; font-weight: 700;">

                    </form>
        </div>
        <?php
                 

                   while($row=mysqli_fetch_assoc($run))

                   {
                    $stockvalue=$row['qty']*$row['pprice']*$row['size'];
                    $total=$total+$stockvalue;
                   

                    
                   






                    ?>

                      <tr id="<?php echo $row['pid'];?>">

                        <td><?php echo $sno++?></td>
                        <td><?php echo $row['pname'];?></td>
                        <td><?php echo $row['size'];?></td>
                        <td><?php echo $row['color'];?></td>
                        <td><?php echo $row['rack'];?></td>
                        <td><?php echo $row['qty'];?></td>
                        <td><?php echo $stockvalue;?></td>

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

              <div class="row">
              <div style="margin-left: 25%;" class="border bg-light "><span class="h3">Total Stock Value:<?php echo $total; ?></span></div>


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
              // $('#btn').click(function()
              // {
              //   $('#export').hide();
                


               

              // });




            //   $('#btn').prop('disabled', true);
            //    $('#date1,#date2').change(function()
            //    {
            //     var $date1= $('#date1').val();
            //     var date2= $('#date2').val();
               
              
            //  if(date1 == "" || date2 == ""){
            
            //   $('#btn').prop('disabled', true);
            //  }else{
            //   $('#btn').prop('disabled', false);

            //  }

            //    });
               $('#btn').click(function(){
                var company_name=$('#company_name').val();
                if(company_name == "")
                {
                   alert("Please Select a Company Name...");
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

      