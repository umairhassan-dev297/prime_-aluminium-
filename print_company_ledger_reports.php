<?php

 session_start();

 require_once('config/connection.php');
 $totaloldbalance=$totalpayments=$totalnewbalance=0;
 if(!isset($_SESSION['id']))

 {

   header('Location:index.php');

 }

 //FETCH COMPANY NAME FROM COMPANY TABLE

// if(mysqli_num_rows($fetch_companies)>0)
// {
//     echo "<script>alert(1)</script>";

// }


 

//  $date=date('Y-m-d');

//  $ins=" UPDATE  `products` SET `date`='$date'";

//  mysqli_query($con,$ins);

 



 ///FETCH PRODUCTS DATA CODE

$copmid=$_GET['id'];
$fetch=mysqli_query($con,"SELECT advance FROM companies WHERE cid='$copmid'");
$r=mysqli_fetch_assoc($fetch);
$cname=mysqli_query($con,"SELECT DISTINCT `name` FROM company_payments WHERE cid='$copmid'");
$fetch_name=mysqli_fetch_assoc($cname);

$sql="SELECT * FROM `company_payments` WHERE `status`=1  AND cid='$copmid'";

$run=mysqli_query($con,$sql);


///FETCH CUSTUMER  DATA CID



// $sql2="SELECT `cid`,`cname` FROM `customers`";

// $run2=mysqli_query($con,$sql2);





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

<body>

  <!--start wrapper-->
  <div class="wrapper">

<?php 

include('sidebar/sidebar.php');



?>

      <div class="site-main-design full-show">
      <div class="input-group mb-4 mt-2"> <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>
          <!-- <input type="text" class="form-control rounded-0 border-0" placeholder="Search For Client"> -->
           <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>
           <div class="container-fluid bg-light mt-3 mb-3">
                 <p><strong>Company Name:<?php echo $fetch_name['name'];?></strong></p>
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

              <table id="" class="table align-middle table-striped">

                

                  <thead class="table-light">

                   <tr>
        
                     <th>Date</th>
                     <th>Description</th>

                     

                     <th>Debit </th>
                     <th>Credit</th>
                     <th>New Balance</th>
              

             

                   </tr>

                  </thead>
                  <tbody id="search_data">
                  

         
                 

                  <?php
                   while($row=mysqli_fetch_assoc($run))

                   {
                    $totaloldbalance=$totaloldbalance+$row['balance'];
                    $totalpayments=$totalpayments+$row['newpayment'];
                    $totalnewbalance=$totalnewbalance+$row['newbalance'];

                    
                   






                    ?>

                      <tr id="<?php echo $row['id'];?>">
                       <td><?php echo $row['date'];?></td>
                        <td><?php echo $row['description'];?></td>

                        

                        
                        <td><?php echo $row['balance'];?></td>
                        <td><?php echo $row['newpayment'];?></td>


                        <td><?php echo $row['newbalance'];?></td>


                      

                       

                 
                       
                       

                        

                        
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

         

            </div>
            <div class="container overflow-hidden">
  <div class="row gy-5 h5">
    <div class="col-4">
      <div class="p-3 border bg-light">Old Balance:<?php echo $totaloldbalance; ?></div>
    </div>
    <div class="col-4">
      <div class="p-3 border bg-light">Payments <?php echo $totalpayments;  ?></div>
    </div>
    <div class="col-4">
      <div class="p-3 border bg-light"
      >New Balance <?php echo $r['advance']; ?></div>
    </div>
  
  </div>
</div>
        </div>

        </div>

        </div>

        </div>

      
        <?php include('footer.php');?>





     




        </body>

        </html>

      