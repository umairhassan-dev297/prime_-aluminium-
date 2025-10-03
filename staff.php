<?php

 session_start();

 require_once('config/connection.php');

 if(!isset($_SESSION['id']))

 {

   header('Location:index.php');

 }



 

//  $date=date('Y-m-d');

//  $ins=" UPDATE  `companies` SET `date`='$date'";

//  mysqli_query($con,$ins);

 



 ///FETCH Companies DATA CODE



$sql="SELECT * FROM `staff` WHERE `status`=1";

$run=mysqli_query($con,$sql);





// PRODUCTS DELETE CODE

  if(isset($_GET['del']))

  {

    $dell_id=$_GET['del'];

    $dell="DELETE  FROM companies WHERE id='$dell_id'";

    if(mysqli_query($con,$dell))

    {

        echo "

        <script>alert('Customer Deleted Successfully')</script>

        ";

    }else{

        echo "

        <script>alert('Fail to Delete Customer')</script>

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
      <div class="text-center"><h3>View Staff</h3></div>
      <div class="site-main-design full-show">
      <div class="input-group mb-4 mt-2"> <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>

<!-- <input type="text" class="form-control rounded-0 border-0" placeholder="Search For Client">  -->
<a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>
    

​

​

        <div class="card">

           



      
        <!-- <p>

<input type="search" class="form-control" placeholder="Filter Data" id="search">

</p>
           -->

          <div class="card-body">

            <div class="table-responsive">

              <table id="dataTable" class="table align-middle table-striped">

            

                  <thead class="table-light">

                   <tr>


                     <th> Name</th>

                     <th>Phone</th>

                    

                     <th>Date</th>

                     <th>Action</th>

                   </tr>

                  </thead>
                  <tbody id="search_data">
                  <?php 
               
                       
                 
                   

                   while($row=mysqli_fetch_assoc($run))

                   {?>

                      <tr id="<?php echo $row['id'];?>">

                     
                        <td><?php echo $row['name'];?></td>

                      

                       
                        <td><?php echo $row['phone'];?></td>
                        <td><?php echo $row['date'];?></td>

                       <td>


                          <a class="text-danger remove" ><i class="bi bi-trash-fill"></i></a>

                       </td>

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
        <script type="text/javascript">
    $(".remove").click(function(){
        var id = $(this).parents("tr").attr("id");
        alert(id);


        if(confirm('Are you sure to remove this record ?'))
        {
            $.ajax({
               url: 'delete_staff.php',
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


      

          

<?php include('footer.php');?>


        </body>

        </html>

      