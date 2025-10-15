<?php

 session_start();

 require_once('config/connection.php');
 $total=0;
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


 $cmp=$_GET['name'];

$sql="SELECT * FROM `products` WHERE qty>0 AND company_name='$cmp' AND `status`=1
";

$run=mysqli_query($con,$sql);


///FETCH CUSTUMER  DATA CID



// $sql2="SELECT `cid`,`cname` FROM `customers`";

// $run2=mysqli_query($con,$sql2);




$sno = 1;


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
                  

               
                
        </div>
        <?php
                 

                   while($row=mysqli_fetch_assoc($run))

                   {
                    $total=$total+$row['qty'];
                    $stockvalue=$row['qty']*$row['pprice']*$row['size'];

                    
                   






                    ?>

                      <tr id="<?php echo $row['pid'];?>">

                        <td><?php echo $sno++?></td>

                        
                        <td><?php echo $row['pname'];?></td>

                        
                        <td><?php echo $row['size'];?></td>
                        <td><?php echo $row['color'];?></td>


                        <td><?php echo $row['rack'];?></td>

                      

                        <td><?php echo $row['qty'];?></td>
                        <td><?php echo $stockvalue;?></td>


                 
                       
                       

                        

                        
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
            <div style="margin-left: 35%;" class="border bg-light col-4"><h3>Total Stock:<?php echo $total; ?></h3></div>

        </div>

        </div>

        </div>

        </div>

      
        <?php include('footer.php');?>

   

       
        </body>

        </html>

      