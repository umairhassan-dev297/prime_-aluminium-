<?php

 session_start();

 require_once('config/connection.php');

 if(!isset($_SESSION['id']))

 {

   header('Location:index.php');

 }
 $t=0;



 

//  $date=date('Y-m-d');

//  $ins=" UPDATE  `products` SET `date`='$date'";

//  mysqli_query($con,$ins);

 



// FETCH PRODUCTS DATA CODE
$invoice_no = $_GET['invoice_no'] ?? '';
$sql = "SELECT `id`, `invoice`, `pname`, `cashparty`, `com_name`, `color`, `size`, `rack`, `qty`, `rate`, `age`, `discount`, `amount`, 
`date`, `cus_name` FROM `sales` WHERE `invoice`='$invoice_no' AND `status`=1";

$run = mysqli_query($con, $sql);



///FETCH CUSTUMER  DATA CID



$sql2="SELECT `cid`,`cname` FROM `customers` WHERE `status`=1";

$run2=mysqli_query($con,$sql2);




// PRODUCTS DELETE CODE

  if(isset($_GET['del']))

  {

    $dell_id=$_GET['del'];

    $dell="DELETE  FROM sales WHERE id='$dell_id'";

    if(mysqli_query($con,$dell))

    {

        echo "

        <script>alert('Sales Deleted Successfully')</script>

        ";

    }else{

        echo "

        <script>alert('Fail to Delete Sale')</script>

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
          <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>


        

​

​  <div class="container">
          <form class="row g-4" method="POST">
                 <div class="col-auto">
                  <label  >Date-From</label>
                  <input type="date" required name="date1" id="date1" class="form-control"  value="email@example.com">
                </div>
               <div class="col-auto">
                <label >Date-To</label>
                <input type="date" required name="date2" id="date2" class="form-control" placeholder="Password">
               </div>
               <!-- <div class="col-auto">
                 
                   <input list="browsers" name="cid" id="cid" class="form-control mt-3">

                    <datalist id="browsers">
                        <?php
                         while($array=mysqli_fetch_assoc($run2))
                         {
                          // print_r($array);
                          ?>
                         <option value="<?php echo $array['cid'];?>"><?php echo $array['cid'];?>/<?php echo $array['cname'];?></option>

                       <?php  }
                         ?>
                     
                      </datalist>
                </div> -->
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

                     <th>Invoice</th>


                     <th>Customer Name</th>
                     <th>CashParty</th>

                     <th>Product Name</th>
                     <th>Company</th>

                     <th>color</th>

                     <th>size</th>

                     <th>Rack</th>
                     <th>Qty</th>
                     <th>Price</th>
                     <th>%age</th>
                     <th>Discount</th>
                     <th>Amount</th>
                   
                     
                     <th>Date</th>
                     


                   </tr>

                  </thead>

                  <tbody id="search_data">
                  

                  <?php 
                  if(isset($_POST['btn']))
                  {
                   
                    $date1=$_POST['date1'];
                   $date2=$_POST['date2']; ?>
                   <div class="form-center mt-3 mb-3" >
                    <form action="view_sale_bill_reports_filter_export.php" method="post">
                        <h1 class="" style="color:#fff ; font-family:sans-serif; font-size: 43px; " >EXPORT Filter TO EXCEL <img src="./dist//icons/export.svg" alt="" style="width:38px;" ></h1>
                                    <input type="submit" name="filter_export"  class="btn btn-primary" value="Export To Excel" style="padding: 9px; border-radius: 8px; border: 1px solid white; font-weight: 700;">
                                    <input type="hidden" name="date1" value="<?php echo $date1; ?>">
                                    <input type="hidden" name="date2" value="<?php echo $date2; ?>">
                                    <input type="hidden" name="invoiceno" value="<?php echo $invoice_no; ?>" id="">

                                </form>
                                </div>


<?php
              
                //    $iddd=51;
                //    echo $cid=$_POST['cid'];
                    $slc="SELECT * FROM sales WHERE invoice='$invoice_no' AND `status`=1 AND `date` BETWEEN '$date1' AND '$date2'";
                    $query=mysqli_query($con,$slc);
                    while($row_filter=mysqli_fetch_assoc($query))
                    {
              


                        $t=$t+$row_filter['amount'];
                        // print_r($row_filter);
                        
                        ?>
                       <tr id="<?php echo $row_filter['id'];?>">
             
             <td><?php echo $row_filter['invoice'];?></td>
             
             
             <td><?php echo $row_filter['cus_name'];?></td>
             <td><?php echo $row_filter['cashparty'];?></td>
             
             <td><?php echo $row_filter['pname'];?></td>
             <td><?php echo $row_filter['com_name'];?></td>
             
             <td><?php echo $row_filter['color'];?></td>
             <td><?php echo $row_filter['size'];?></td>
             <td><?php echo $row_filter['rack'];?></td>
             <td><?php echo $row_filter['qty'];?></td>
             <td><?php echo $row_filter['rate'];?></td>
             <td><?php echo $row_filter['age'];?></td>
             <td><?php echo round($row_filter['discount']);?></td>
             <td><?php echo round($row_filter['amount']);?></td>
         
             
             
             <td><?php echo $row_filter['date'];?></td>
             
            
             
             </tr>
             
             
                    <?php }?>
                    
             
             

                 <?php }else{?>
                  <div class="form-center mt-3 mb-3" >
        <form action="view_sale_bill_reports_export.php" method="POST">
                        <input type="submit" name="export" id="export"  class="btn btn-primary" value="Export All To Excel" style="padding: 9px; border-radius: 8px; border: 1px solid white; font-weight: 700;">
                        <input type="hidden" name="invoice_no" value="<?php echo $invoice_no; ?>">
            </form>
            </div>
                
<?php
                   while($row=mysqli_fetch_assoc($run))

                   {
                  
                    $t=$t+$row['amount'];
                    ?>

                      <tr  id="<?php echo $row['id'];?>">

                        <td><?php echo $row['invoice'];?></td>


                        <td><?php echo $row['cus_name'];?></td>
                        <td><?php echo $row['cashparty'];?></td>

                        <td><?php echo $row['pname'];?></td>
                        <td><?php echo $row['com_name'];?></td>

                        <td><?php echo $row['color'];?></td>
                        <td><?php echo $row['size'];?></td>
                        <td><?php echo $row['rack'];?></td>
                        <td><?php echo $row['qty'];?></td>
                        <td><?php echo $row['rate'];?></td>
                        <td><?php echo $row['age'];?></td>
                        <td><?php echo round($row['discount']);?></td>
                        <td><?php echo round($row['amount']);?></td>
               

                        <td><?php echo $row['date'];?></td>
                       </td>


                 

                     </tr>



                   <?php }

                   }

                  ?>

                 
                  

            </tbody>

         </table>
         <h3 style="margin-left: 70%; margin-top:20px;">Total:<?php echo $t;?></h3>


            </div>

        </div>

        </div>

        </div>

        </div>

      
        <?php include('footer.php');?>

    <script type="text/javascript">
    $(".remove").click(function(){
        var id = $(this).parents("tr").attr("id");
        // alert(id);


        if(confirm('Are you sure to remove this record ?'))
        {
            $.ajax({
               url: 'delete_sale.php',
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
          

            // $(document).ready(function(){

            //   $("#search").keyup(function(){

            //     var val= $("#search").val();

            //     // alert(val);

            //     $.ajax({

            //       url:"sales_search_ajax.php",

            //       method:"POST",

            //       data:{val:val},

            //       success:function(data)

            //       {

            //           $("#search_data").html(data);

            //       }





            //     });



            //   });



            // });

            $(document).ready(function(){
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
                $("#btn").click(function(){
                    var date1=$("#date1").val();
                    var date2=$("#date2").val();
                    var cid=$("#cid").val();
                    // alert(date1);alert(date2);alert(cid);

                    $.ajax({
                        // url:"date_filter.php",
                        method:"POST",
                        data:{
                            date1:date1,
                            date2:date2,
                            cid:cid,
                         },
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

      