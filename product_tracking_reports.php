<?php

 session_start();

 require_once('config/connection.php');

 if(!isset($_SESSION['id']))

 {

   header('Location:index.php');

 }

//==========================FETCH PRODUCT================================
 $product_fetch=mysqli_query($con,"SELECT DISTINCT pname FROM products");
 //==========================FETCH COMPANY================================
 $company_fetch=mysqli_query($con,"SELECT DISTINCT cname FROM companies");



 
// =================== PAGINATION CONFIG ===================
$records_per_page = 25; // Number of rows per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $records_per_page;

// =================== MAIN QUERY ===================
$sql = "SELECT purchase.pname, purchase.color, purchase.size, purchase.qty AS purchase_qty,
purchase.rate, purchase.date, purchase.company_name,
sales.id AS sale_id, sales.cus_name, sales.qty AS sale_qty,
sales.invoice, sales.date AS sale_date, sales.feets AS sale_feet
FROM purchase
LEFT JOIN sales ON purchase.productid = sales.pid
LIMIT $records_per_page OFFSET $offset";

$run = mysqli_query($con, $sql);

// =================== COUNT TOTAL RECORDS ===================
$count_query = mysqli_query($con, "SELECT COUNT(*) AS total FROM purchase");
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
<?php 
include('sidebar/sidebar.php');
?>
 <div class="text-center"><h3>Product Tracking Reports</h3></div>

      <div class="site-main-design full-show">
      <div class="input-group mb-4 mt-2"> <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>
          <!-- <input type="hidden" class="form-control rounded-0 border-0" placeholder="Search For Client">  -->
          <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>
          <div class="row g-2">
            <div class="col-6">
                <span class="h3 mb-4 mt-2">Search By Date...</span>
            <form class="row g-4" method="POST">
                 <div class="col-auto">
                  <label  >Date-From</label>
                  <input type="date" required  name="date1" id="date1" class="form-control">
                </div>
               <div class="col-auto">
                <label >Date-To</label>
                <input type="date" required name="date2" id="date2" class="form-control" >
               </div>
              
             <div class="col-auto">
              <button type="submit"id="btn" name="btn" class="btn btn-outline-dark mt-4">Filter Data</button>
             </div>
         </form> 
            </div>
            <div class="col-6">
            <span class="h3 mb-4 mt-2">Search By Product Name...</span>
            <form class="row g-4" method="POST">
                 <div class="col-auto">
                  <label  >Search By Product</label>
                  <input type="text" autocomplete="off" list="browsers" name="product" id="product" class="form-control">               
                  <datalist id="browsers">
                   <?php
                    while($rowprod=mysqli_fetch_assoc($product_fetch))
                    {?>
                    
                    <option value="<?php echo $rowprod['pname']; ?>"><?php echo $rowprod['pname']; ?></option>
                  
                    <?php }

                    ?>
                     </datalist>
                </div>
                <div class="col-auto">
                  <label  >Search By Company</label>
                  <input type="text" autocomplete="off" list="browser" name="company" id="company" class="form-control">               
                  <datalist id="browser">
                   <?php
                    while($rowcomp=mysqli_fetch_assoc($company_fetch))
                    {?>
                    
                    <option value="<?php echo $rowcomp['cname']; ?>"><?php echo $rowcomp['cname']; ?></option>
                  
                    <?php }

                    ?>
                     </datalist>
                </div>
              
             <div class="col-auto">
              <button type="submit"id="compbtn" name="compbtn" class="btn btn-outline-dark mt-4">Filter Data</button>
             </div>
         </form> 

            </div>

          </div>
       

​

        <div class="card">

           



      

         
          

          </div> 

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
                     <!-- <th>Invoice</th> -->
                     <th>Date</th>
                     <th>Customer</th>
                     <th>Sale QTY</th>
                     <th>Size</th>
                     <th>invoice</th>
                     <th>Date</th>
                      
                   
                   </tr>

                  </thead>

                  <tbody id="search_data">


                 <?php
                   if(isset($_POST['btn'])){
                    $date1=$_POST['date1'];
                    $date2=$_POST['date2'];
                   $date_filter= mysqli_query($con,"SELECT `purchase`.`pname`, `purchase`.`color`, `purchase`.`size`, `purchase`.`qty` as purchase_qty, `purchase`.`rate`, `purchase`.`date`, `purchase`.`company_name`,sales.id as sale_id,sales.cus_name,sales.qty as sale_qty, sales.invoice ,sales.date as sale_date,sales.feets as sale_feet FROM `purchase` LEFT JOIN `sales` ON `purchase`.`productid` = `sales`.`pid`
                     WHERE  purchase.`date` AND sales.date BETWEEN '$date1' AND '$date2'");
                     while($row_date=mysqli_fetch_assoc($date_filter))
                     {?>
                     <tr>
                        <td><?php echo $row_date['company_name'];?></td>
                        <td><?php echo $row_date['pname'];?></td>
                        <td><?php echo $row_date['color'];?></td>
                        <td><?php echo $row_date['size'];?></td>
                        <td><?php echo $row_date['rate'];?></td>
                        <td><?php echo $row_date['purchase_qty'];?></td>
                        <td><?php echo $row_date['date'];?></td>
                        <td><?php echo $row_date['cus_name'];?></td>
                        <td><?php echo $row_date['sale_qty'];?></td>
                        <td><?php echo $row_date['sale_feet']; ?></td>
                        <td><?php echo $row_date['invoice'];?></td>
                        <td><?php echo $row_date['sale_date'];?></td>
                     </tr>
                     <?}
                     





                   }elseif(isset($_POST['compbtn']))
                   {
                    $product=$_POST['product'];
                    $company=$_POST['company'];
                    $fetch_filter=mysqli_query($con,"SELECT `purchase`.`pname`, `purchase`.`color`, `purchase`.`size`, `purchase`.`qty` as purchase_qty, `purchase`.`rate`, `purchase`.`date`, `purchase`.`company_name`,sales.id as sale_id,sales.cus_name,sales.qty as sale_qty, sales.invoice ,sales.date as sale_date,sales.feets as sale_feet FROM `purchase` LEFT JOIN `sales` ON `purchase`.`productid` = `sales`.`pid`

                    WHERE  purchase.`pname`='$product' AND sales.pname='$product' OR `purchase`.`company_name`='$company' AND `sales`.`com_name`='$company'");
                    
                      while($row_filter=mysqli_fetch_assoc($fetch_filter))
                      {?>
                       <tr>
                        <td><?php echo $row_filter['company_name'];?></td>
                        <td><?php echo $row_filter['pname'];?></td>
                        <td><?php echo $row_filter['color'];?></td>
                        <td><?php echo $row_filter['size'];?></td>
                        <td><?php echo $row_filter['rate'];?></td>
                        <td><?php echo $row_filter['purchase_qty'];?></td>
                        <td><?php echo $row_filter['date'];?></td>
                        <td><?php echo $row_filter['cus_name'];?></td>
                        <td><?php echo $row_filter['sale_qty'];?></td>
                        <td><?php echo $row_filter['sale_feet']; ?></td>
                        <td><?php echo $row_filter['invoice'];?></td>
                        <td><?php echo $row_filter['sale_date'];?></td>

                     </tr>


                     <?php }
                   }
                   else{
                   while($row=mysqli_fetch_assoc($run))

                   {
                  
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
      
        <?php include('footer.php');?>


    <script type="text/javascript">
    $(".remove").click(function(){
        var id = $(this).parents("tr").attr("id");
        if(confirm('Are you sure to remove this record ?'))
        {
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

            $(document).ready(function(){
              // $('#del_btn').click(function(){
              //   // var id=$(this).val();
              //   var id= $('#del_btn').val();
              //   alert(id);
              // });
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
              $("#search").keyup(function(){
                var val= $("#search").val();
                alert(val);

                $.ajax({

                  url:"product_search_ajax.php",

                  method:"POST",

                  data:{val:val},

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

