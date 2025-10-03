<?php

 session_start();

 require_once('config/connection.php');

 if(!isset($_SESSION['id']))

 {

   header('Location:index.php');

 }



 

//  $date=date('Y-m-d');

//  $ins=" UPDATE  `customers` SET `date`='$date'";

//  mysqli_query($con,$ins);

 



 ///FETCH PRODUCTS DATA CODE



$sql="SELECT * FROM `cashout`";

$run=mysqli_query($con,$sql);




?>



  



<!doctype html>

<html lang="en" class="light-theme">

​

<?php require_once('header.php');?>

​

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
          <center>
             <div>
                <span class="h3 bg-light border rounded p-2">
                  Total Amount:<?php echo $total; ?>
                </span>

             </div>
          </center>
         <div class="container overflow-hidden">
 
</div>

            </div>

        </div>

        </div>

        </div>

        </div>

      
        <?php include('footer.php');?>

 

          


        </body>

        </html>

      