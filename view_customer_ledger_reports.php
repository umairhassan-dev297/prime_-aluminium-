<?php

 session_start();

 require_once('config/connection.php');
 $totaloldbalance=$totalpayments=$totalnewbalance=0;
 if(!isset($_SESSION['id']))

 {

   header('Location:index.php');

 }
 ///FETCH PRODUCTS DATA CODE
 $customer_id=$_GET['id'];
 $cname=mysqli_query($con,"SELECT DISTINCT `name` FROM customer_payments WHERE cid='$customer_id' ");
 $fetch_name=mysqli_fetch_assoc($cname);

$sql="SELECT * FROM `customer_payments` WHERE `status`=1  AND cid='$customer_id'";
$run=mysqli_query($con,$sql);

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


<?php require_once('header.php');?>


<style>
  .table td, .table th {
    text-align: center;
}

</style>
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
                 <p><strong>Customer Name:<?php echo $fetch_name['name'];?></strong></p>
               </div>
        

  <div class="container">
          <form class="row g-4" method="POST">
                 <div class="col-auto">
                  <label  >Date-From</label>
                  <input type="date"  name="date1" required id="date1" class="form-control"  >
                </div>
               <div class="col-auto">
                <label >Date-To</label>
                <input type="date" autocomplete="off" required  name="date2" id="date2" class="form-control" >
               </div>
               
               
              
             <div class="col-auto">
              <button type="submit"id="btn" name="btn" class="btn btn-outline-dark mt-4">Filter Data</button>
             </div>
         </form>
          </div>
        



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
                     <th>Date</th>
                     <th>Description</th>
                     <th>Debit</th>
                     <th>Credit</th>
                     <th>New Balance</th>
                     <!-- <th>Productid</th> -->
                     

                 

                     <!-- <th>Total amount</th> -->

                     <!-- <th>Date</th> -->
             

                   </tr>

                  </thead>
                  <tbody id="search_data">
                  

                  <?php 
                  $sno=1;
                  if(isset($_POST['btn']))
                  { 
                    
                    $date1=$_POST['date1'];
                   $date2=$_POST['date2'];
                   ?>
                     <div class="form-center mt-3 mb-3" >
                    <form action="customer_ledger_reports_export_filter.php" method="post">
                        <h1 class="" style="color:#fff ; font-family:sans-serif; font-size: 43px; " >EXPORT Filter TO EXCEL <img src="./dist//icons/export.svg" alt="" style="width:38px;" ></h1>
                                    <input type="submit" name="filter_export"  class="btn btn-primary" value="Export To Excel" style="padding: 9px; border-radius: 8px; border: 1px solid white; font-weight: 700;">
                                    
                                    <input type="hidden" name="date1" value="<?php echo $date1; ?>">
                                    <input type="hidden" name="date2" value="<?php echo $date2; ?>">
                                    <input type="hidden" name="customer_id" value="<?php echo  $customer_id; ?>" id="">

                                </form>
                             </div>
                 
                   <?php
                //    $iddd=51;
                //    echo $cid=$_POST['cid'];
                    $slc="SELECT * FROM customer_payments WHERE `status`=1  AND  cid='$customer_id' AND  `date` BETWEEN '$date1' AND '$date2'";
                    $query=mysqli_query($con,$slc);
                    while($row_filter=mysqli_fetch_assoc($query))
                    {
                        $totaloldbalance=$totaloldbalance+$row_filter['oldbalance'];
                        $totalpayments=$totalpayments+$row_filter['payments'];
                        $totb=$totb+$row_filter['newbalance'];
                       
                        // print_r($row_filter);
                        
                        ?>
                       <tr id="<?php echo $row_filter['id'];?>">
                       <td><?php echo $row_filter['date'];?></td>
                        <td><?php echo $row['decription'];?></td>
                        
                        
                        
                        <td><?php echo $row_filter['oldbalance'];?></td>
                        <td><?php echo $row_filter['payments'];?></td>


                          
                        
                        
                        <td><?php echo $row_filter['newbalance'];?></td>

    

            
             

             
             
            
             
             <!-- <td> -->
             
               <!-- <a  href="update_product.php?upd=" id="click"   class="text-info"><i class="bi bi-pencil-fill"></i></a>  -->
             
               <!-- <a class="text-danger remove" ><i class="bi bi-trash-fill"></i></a>
               <a href="viewpurchases.php?id=<?php echo $row_filter['pcode'];?>"><i class="fa-solid fa-eye"></i></a> -->

<!--              
             </td> -->
             
             </tr>
             
             
                    <?php }?>
                    <!-- <tr><td>Total Sale:<?php echo $t;?></td></tr> -->
             
             

                 <?php
                      $q=mysqli_query($con,"SELECT newbalance FROM customer_payments WHERE cid='$customer_id' AND status=1 AND  `date` BETWEEN '$date1' AND '$date2'   ORDER BY id DESC LIMIT 1");
                      $r=mysqli_fetch_assoc($q);
                
                }else{ ?>
                  <div class="form-center mt-3 mb-3" >
        <form action="customer_ledger_reports_export.php" method="POST">
        <input type="hidden" name="customer_id" value="<?php echo $customer_id; ?>" id="">

                        <input type="submit" name="export" id="export"  class="btn btn-primary" value="Export All To Excel" style="padding: 9px; border-radius: 8px; border: 1px solid white; font-weight: 700;">
                        <a href="print_customer_ledger_reports.php?id=<?php echo  $customer_id; ?>" class="btn btn-primary">Print</a>
            </form>
            </div>
                 
<?php
                   while($row=mysqli_fetch_assoc($run))


                   {
                    $totaloldbalance=$totaloldbalance+$row['oldbalance'];
                    $totalpayments=$totalpayments+$row['payments'];
                    // $totb=$totb+$row['newbalance'];
                 
                    ?>

                      <tr id="<?php echo $row['id'];?>">
                        <td><?php echo $row['date'];?></td>
                        <td><?php echo $row['description'];?></td>
                        <td><?php echo $row['oldbalance'];?></td>
                        <td><?php echo $row['payments'];?></td>
                        <td><?php echo $row['newbalance'];?></td>


                      

          

                 
                       
                       

                        

                        
                       <!-- <td> -->

                          <!-- <a  href="update_product.php?upd=" id="click"   class="text-info"><i class="bi bi-pencil-fill"></i></a>  -->

                          <!-- <a type="button" class="text-danger remove" ><i class="bi bi-trash-fill"></i></a>
                          <a href="viewpurchases.php?id=<?php echo $row['pcode'];?>"><i class="fa-solid fa-eye"></i></a> -->

                       <!-- </td> -->

                     </tr>



                   <?php }
                     $q=mysqli_query($con,"SELECT newbalance FROM customer_payments WHERE cid='$customer_id' AND status=1   ORDER BY id DESC LIMIT 1");
                     $r=mysqli_fetch_assoc($q);

                   }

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
    <div class="col-3">
      <?php
        $balance_query= mysqli_query($con,"SELECT newbalance FROM `customer_payments` WHERE  cid='$customer_id'  ORDER BY id DESC LIMIT 1");
       $fetch_balance=mysqli_fetch_assoc( $balance_query);
       ?>
      <div class="p-3 border bg-light">New Balance <?php echo  $r['newbalance']; ?></div>
    </div>
  
  </div>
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

      