<?php

session_start();

require_once('config/connection.php');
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




$run=mysqli_query($con,"SELECT   * FROM `staffpayment` WHERE `status`=1");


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
<div class="text-center"><h3>Staff Ledger Reports</h3></div>
     <div class="site-main-design full-show">
     <div class="input-group mb-4 mt-2"> <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>
         <!-- <input type="text" class="form-control rounded-0 border-0" placeholder="Search For Client"> -->
          <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>

       



​

       <div class="card">

          



     

         <!-- <div class="card-header py-3">
           <form action="">
           <a href="generate_customers_ledger_pdf_all.php" class="btn form-btn" >Generate Pdf</a>

           </form>
         

         </div>
        -->

         <div class="card-body">
            <p>

             <a href="all_staff_ledger_print.php" class="btn btn-primary">Print</a>

            </p>

           <div class="table-responsive">

             <table id="dataTable" class="table align-middle table-striped">

               

                 <thead class="table-light">

                  <tr>

                    <th>Sr no</th>

                    

                   
                    <th>Staff</th>
                    <th>Amount</th>
                    <th>Description</th>
                    <th>Action</th>
                  
                    

                

                    

            

                  </tr>

                 </thead>
                 <tbody id="search_data">
                 

                 <?php 
                 $tot=0;
                 $sno=1;
                        while($row=mysqli_fetch_assoc($run))

                  {
                   $tot=$tot+$row['amount'];
                  
                  

                   
                  






                   ?>

                     <tr id="<?php echo $row['id'];?>">

                       <td><?php echo $sno++?></td>

                       
                     
                       <td><?php echo $row['staff'];?></td>
                       <td><?php echo $row['amount'];?></td>

                       
                       <td><?php echo $row['des'];?></td>
                     

                     
                
                      
                      

                       

                       
                      <td>

                         <a  href="update_staff_ledger.php?id=<?php echo $row['id']; ?>" id="click"   class=" btn btn-primary">Update</a> 

                         <a type="button" class=" remove btn btn-primary" >Delete</a>
                        <!--  <a href="viewpurchases.php?id=<?php echo $row['pcode'];?>"><i class="fa-solid fa-eye"></i></a> -->

                      </td>

                    </tr>



                  <?php }

                  

                 ?>

                
                 

           </tbody>


                 

        </table>

        

           </div>
           <div class="container overflow-hidden">
 <div class="row gy-5 h5">
  
   <div class="col-3">
     <div class="p-3 border bg-light">Total Balance <?php echo $tot; ?></div>
   </div>
 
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
      //  alert(id);return false;


       if(confirm('Are you sure to remove this record ?'))
       {
           $.ajax({
              url: 'delete_staff_ledger.php',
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

    




           $(document).ready(function(){
             $('#btn').prop('disabled', true);
              $('#date1,#date2').change(function()
              {
               var $date1= $('#date1').val();
               var date2= $('#date2').val();
              
             
            if(date1 == "" || date2 == ""){
           
             $('#btn').prop('disabled', true);
            }else{
             $('#btn').prop('disabled', false);

            }

              });
              $('#btn').click(function(){
               var customer_name=$('#customer_name').val();
               if(customer_name == "")
               {
                  alert("Please Select a Customer Name...");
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

     