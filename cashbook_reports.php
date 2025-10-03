
<?php

 session_start();

 require_once('config/connection.php');

 if(!isset($_SESSION['id']))

 {

   header('Location:index.php');

 }

//==========================FETCH PRODUCT================================
 $product_fetch=mysqli_query($con,"SELECT DISTINCT pname FROM products
 ");
 //==========================FETCH COMPANY================================
 $company_fetch=mysqli_query($con,"SELECT DISTINCT cname FROM companies
 ");



 

//  $date=date('Y-m-d');

//  $ins=" UPDATE  `products` SET `date`='$date'";

//  mysqli_query($con,$ins);

 



 ///FETCH PRODUCTS DATA CODE

 $sql = "SELECT payments AS customer_payments,date AS date FROM customer_payments
 UNION ALL
 SELECT amount AS cashin_amount,date AS date FROM cashin
 UNION ALL

 SELECT newpayment AS company_payments,date AS date FROM company_payments
 UNION ALL
 SELECT amont AS cashout_amount,date AS date FROM cashout
 UNION ALL
 SELECT amount AS staffpayment_amount,date AS date FROM staffpayment";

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
 <div class="text-center"><h3>Cash Tracking Reports</h3></div>

      <div class="site-main-design full-show">
      <div class="input-group "> <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>
          <!-- <input type="hidden" class="form-control rounded-0 border-0" placeholder="Search For Client">  -->
          <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>


        

         
       

​

        <div class="card">
            </div> 

          <div class="card-body">

            

            <div class="table-responsive">

              <table id="dataTable" class="table align-middle table-striped">

                

                  <thead class="table-light">

                   <tr>

                     
                     <th>Sr #</th>
                     <th>Date</th>
                     <th>Cashin</th>
                     <th>Cashout</th>
                     <th>Cash in Hand</th>
                    
                  
                      
                   
                   </tr>

                  </thead>

                  <tbody id="search_data">


                 <?php
                
            
                   while($row=mysqli_fetch_assoc($run))

                   {
                    $sno=1;
                  
                    ?>
                     
                      <tr>
                       <td><?php echo $sno++?></td>
                       <td><?php echo $row['date']; ?></td>
                        <td><?php echo $row['customer_payments']+$row['cashin_amount'];?></td>
                        <td><?php echo $row['company_payments']+$row['cashout_amount']+$row['staffpayment_amount'];?></td>
                       

                     </tr>



                   <?php } 



                  ?>

                 

                  

            </tbody>

         </table>

            </div>

        </div>

        </div>

        </div>

        </div>

      
        <?php include('footer.php');?>






       
        </body>

        </html>

      