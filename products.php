<?php

 session_start();

 require_once('config/connection.php');

 if(!isset($_SESSION['id']))

 {

   header('Location:index.php');

 }



 

//  $date=date('Y-m-d');

//  $ins=" UPDATE  `products` SET `date`='$date'";

//  mysqli_query($con,$ins);

 



 ///FETCH PRODUCTS DATA CODE



$sql="SELECT * FROM `products` WHERE `status`=1;";

$run=mysqli_query($con,$sql);





// PRODUCTS DELETE CODE

  // if(isset($_GET['del']))

  // {

  //   $dell_id=$_GET['del'];

  //   $dell="DELETE  FROM products WHERE id='$dell_id'";

  //   if(mysqli_query($con,$dell))

  //   {

  //       echo "

  //       <script>alert('Product Deleted Successfully')</script>

  //       ";

  //   }else{

  //       echo "

  //       <script>alert('Fail to Delete Product')</script>

  //       ";

  //   }

  // }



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
     <div class="text-center"><h3>View Products</h3></div>
      <div class="site-main-design full-show">
      
      <div class="input-group mb-4 mt-2"> <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>
         
          <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> 
        
        </div>


        

​      <div class="row">
   <div class="col-10">
   <form class="row g-4" method="POST">
                 <div class="col-auto">
                  <label  >Date-From</label>
                  <input type="date"  name="date1" id="date1" class="form-control"  value="email@example.com">
                </div>
               <div class="col-auto">
                <label >Date-To</label>
                <input type="date"  name="date2" id="date2" class="form-control" placeholder="Password">
               </div>
              
             <div class="col-auto">
              <button type="submit"id="btn" name="btn" class="btn btn-outline-dark mt-4">Filter Data</button>
             </div>
         </form>

   </div>
   <div class="col-2">
      <form action="product_exp.php" method="POST">
      <button class="btn btn-primary" type="submit" name="exp_btn"><i class="fa-solid fa-cloud-arrow-down"></i> Export Products</button>

       </form>
   </div>
   
     </div>
        
         <!-- <div class="container col-6 bg-light  p-2 ">
           <form action="update_products_import.php" method="POST" class="row g-3" enctype="multipart/form-data">
            <div class="col-3">
           <strong>Update Products</strong>
            <input type="file" name="file" class="form-control" id="">

            </div>
            <div class="col-2 ">
            <input type="submit"  name="updateimport" value="Update Products" class=" mt-3 btn btn-dark">

            </div>
            

           </form> 
           
         </div> -->
         <form action="update_products_import.php" enctype="multipart/form-data" method="POST">
            <div class="col-12 row">
           <div class="col-3">
           <strong>Change Rates</strong>
           <input type="file" name="file" class="form-control" id="">

           </div>
           <div class="col-2 ">
           <input type="submit" name="updateimport" value="Update Products" class=" mt-4 btn btn-dark">

           </div></div>
           </form>
           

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

                     <th>S-id</th>

                     <th>Product Name</th>

                     <th>Color</th>

                     <th>Size</th>

                     <th>PPrice</th>

                     <th>SPrice</th>
                     <th>Quantity</th>

                     <th>Date</th>

                     <th>Action</th>

                   </tr>

                  </thead>

                  <tbody id="search_data">


                  <?php 
                  if(isset($_POST['btn']))
                  {
                    $t=0;
                    $date1=$_POST['date1'];
                    // if(strtotime($date1) == '')
                    // {
                      
                    //   $dateerror= "<div class='alert alert-warning alert-dismissible fade show' role='alert'>
                    //   <strong>Holy guacamole!</strong> You should check in on some of those fields below.
                    //   <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                    // </div>";
                    // die();
                    
                    
                    // }
                   $date2=$_POST['date2'];
                //    $iddd=51;
                //    echo $cid=$_POST['cid'];
                    $slc="SELECT * FROM products WHERE `date` BETWEEN '$date1' AND '$date2'";
                    $query=mysqli_query($con,$slc);
                    while($row_filter=mysqli_fetch_assoc($query))
                    {
                        
                        // print_r($row_filter);
                        
                        ?>
                       <tr id="<?php echo $row_filter['pid'] ?>">

                        <td><?php echo $row_filter['pid'];?></td>

                        <td><?php echo $row_filter['pname'];?></td>

                        <td><?php echo $row_filter['color'];?></td>

                        <td><?php echo $row_filter['size'];?></td>

                        
                        <td><?php echo $row_filter['pprice'];?></td>
                        <td><?php echo $row_filter['sprice'];?></td>
                        <td><?php echo $row_filter['qty'];?></td>

                        <td><?php echo $row_filter['date'];?></td>

                       <td>

                          <a  href="update_product.php?id=<?php echo $row_filter['pid'];?>" id="click"   class="text-info"><i class="bi bi-pencil-fill"></i></a> 

                          <a  class="text-danger remove" ><i class="bi bi-trash-fill"></i></a>

                       </td>

                     </tr>

             
             
                    <?php } }else{

                   while($row=mysqli_fetch_assoc($run))

                   {
                  
                    ?>
                     
                      <tr id="<?php echo $row['pid'] ?>">

                        <td><?php echo $row['pid'];?></td>

                        <td><?php echo $row['pname'];?></td>

                        <td><?php echo $row['color'];?></td>

                        <td><?php echo $row['size'];?></td>

                       
                        <td><?php echo $row['pprice'];?></td>
                        <td><?php echo $row['sprice'];?></td>
                        <td><?php echo $row['qty'];?></td>

                        <td><?php echo $row['date'];?></td>

                       <td>

                          <a  href="update_product.php?id=<?php echo $row['pid'];?>" id="click"   class="text-info"><i class="bi bi-pencil-fill"></i></a> 

                          <a  class="text-danger remove" ><i class="bi bi-trash-fill"></i></a>

                       </td>

                     </tr>



                   <?php } }



                  ?>

                 

                  

            </tbody>

         </table>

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

      