<?php

 session_start();

 require_once('config/connection.php');

 if(!isset($_SESSION['id']))

 {

   header('Location:index.php');

 }
// ✅ PAGINATION SETUP
$records_per_page = 25; // you can change the limit
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $records_per_page;

// ✅ COUNT TOTAL RECORDS
$total_records_query = mysqli_query($con, "SELECT COUNT(*) AS total FROM `cashout`");
$total_records = mysqli_fetch_assoc($total_records_query)['total'];
$total_pages = ceil($total_records / $records_per_page);

// ✅ FETCH RECORDS FOR CURRENT PAGE
$sql = "SELECT * FROM `cashout` ORDER BY id DESC LIMIT $records_per_page OFFSET $offset";
$run = mysqli_query($con, $sql);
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
      <div class="text-center"><h3>Other CashOut</h3></div>

      <div class="site-main-design full-show">
      <div class="input-group mb-4 mt-2"> <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>
          <!-- <input type="text" class="form-control rounded-0 border-0" placeholder="Search For Client"> -->
           <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>


      <!-- <form class="row g-4" method="POST">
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
         </form> -->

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

                  
                     <th>Type</th>

                    
                     <th>Amount</th>
                     <th>Staff</th>
                     
                     
                     <th>Description</th>
                     <th>Date</th>
                   

                   </tr>

                  </thead>
                  <tbody id="search_data">
                  <?php 
                  $total=0;


                   while($row=mysqli_fetch_assoc($run))

                   {
                        $total=$total+$row['amont'];
                    ?>
   
                      <tr id="<?php echo $row['id'];?>">

                        <td><?php echo $row['type'];?></td>

                        <td><?php echo $row['amont'];?></td>
                        <td><?php echo $row['staff'];?></td>

                        
                        
                        <td><?php echo $row['des'] ?></td>
                    



                       

                        <td><?php echo $row['date'];?></td>

                    

                     </tr>



                      <?php } 



                  ?>

                 

                  

            </tbody>

         </table>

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

 

          


        </body>

        </html>

      