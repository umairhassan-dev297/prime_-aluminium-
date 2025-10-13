<?php
session_start();
// session_destroy();

$_SESSION['customer'] = '';
$_SESSION['customerid'] = '';

require_once('config/connection.php');
$validationerror = "";
$_SESSION['others'] = 0;

$fet1 = "SELECT `pid` FROM products ORDER BY `pid` DESC LIMIT 1";
$run1 = mysqli_query($con, $fet1);
$fet2 = "SELECT `cid` FROM companies ORDER BY `cid` DESC LIMIT 1";
$runn2 = mysqli_query($con, $fet2);

if (!isset($_SESSION['id'])) {
    header('Location:index.php');
    exit();
}

// FETCH INVOICE NUMBERING DATA FROM SALES
$fetchserial = "SELECT `invoice` FROM `sales` ORDER BY `invoice` DESC LIMIT 1";
$runserial = mysqli_query($con, $fetchserial);

// FETCH COMPANY 
$sql = "SELECT `cid`,`cname` FROM `companies` WHERE `status`=1";
$run = mysqli_query($con, $sql);

// FETCH PRODUCT
$sql2 = "SELECT DISTINCT `pname` FROM `products`";
$run2 = mysqli_query($con, $sql2);

// FETCH CUSTOMER
$query = "SELECT cname FROM `customers` WHERE `status`=1";
$r = mysqli_query($con, $query);

// ADD NEW COMPANY
if (isset($_POST['btn-company'])) {
    $cid = $_POST['cid'];
    $cname = $_POST['cname'];
    $ccity = $_POST['ccity'];
    $phone = $_POST['phone'];
    $advance = 0;
    $unpaid = 0;
    $com_date = date('Y-m-d');
    
    if (empty($cid) || empty($cname) || empty($ccity)) {
        echo "<script>alert('Kindly Fill all the Fields');</script>";
    } else {
        $ins = "INSERT INTO `companies`(`cid`, `cname`, `ccity`,`phone`,`advance`,`date`)
                VALUES ('$cid','$cname','$ccity','$phone','$advance','$com_date')";

        if (mysqli_query($con, $ins)) {
            echo "<script>alert('Add Company Successfully')</script>";
            echo "<script>window.location.href='salesEntry.php'</script>";
            exit;
        } else {
            echo "<script>alert('Fail to Add Company')</script>";
        }
    }
}

// ADD NEW PRODUCT
if (isset($_POST['btn-product'])) {
    $pid = $_POST['pid'];
    $qty = $_POST['qty'];
    $pname = $_POST['pname'];
    $pprice = $_POST['pprice'];
    $pcolor = $_POST['pcolor'];
    $psize = $_POST['psize'];
    $sprice = $_POST['sprice'];
    $rack = $_POST['rack'];
    $pdate = date('Y-m-d');

    if (empty($pid) || empty($pname) || empty($pcolor) || empty($psize) || empty($sprice)) {
        echo "<script>alert('Kindly Fill all the Fields');</script>";
    } else {
        $ins = "INSERT INTO `products`(`pid`, `pname`, `color`, `size`,`pprice`, `sprice`,`rack`,`date`,`qty`,`feet`)
                VALUES ('$pid','$pname','$pcolor','$psize','$pprice','$sprice',0,'$pdate',0,0)";

        if (mysqli_query($con, $ins)) {
            echo "<script>alert('Add Product Successfully')</script>";
            echo "<script>window.location.href='salesEntry.php'</script>";
        } else {
            echo "<script>alert('Fail to Add Product')</script>";
        }
    }
}

// BILL DATA - FIXED VERSION
if (isset($_POST['submit'])) {
    // Get and sanitize all POST values with proper validation
    $pname = isset($_POST['pname']) ? trim($_POST['pname']) : '';
    $color = isset($_POST['color']) ? trim($_POST['color']) : '';
    $size = isset($_POST['size']) ? trim($_POST['size']) : '';
    $id = isset($_POST['id']) ? trim($_POST['id']) : '';
    $rack = isset($_POST['rack']) ? trim($_POST['rack']) : '';
    
    // Convert numeric values to proper types with validation
    $rate = isset($_POST['prate']) ? floatval($_POST['prate']) : 0;
    $feets = isset($_POST['feets']) ? floatval($_POST['feets']) : 0;
    $changerate = isset($_POST['changerate']) ? floatval($_POST['changerate']) : 0;
    $qty = isset($_POST['qty']) ? intval($_POST['qty']) : 0;
    
    // Set default values for optional fields
    $prstg = isset($_POST['prstg']) ? floatval($_POST['prstg']) : 0;
    $discount = isset($_POST['discount']) ? floatval($_POST['discount']) : 0;
    $amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;

    // Maintain selected date across entries using session
if (isset($_POST['date']) && !empty($_POST['date'])) {
    $_SESSION['selected_date'] = $_POST['date'];
}

if (isset($_SESSION['selected_date'])) {
    $date = $_SESSION['selected_date'];
} else {
    $date = date('Y-m-d'); // Default if not yet set
}

    $company_name = isset($_POST['company_name']) ? $_POST['company_name'] : '';

    // Get company ID
    $company_id = 0;
    if (!empty($id)) {
        $cmp_id = mysqli_query($con, "SELECT company_id FROM products WHERE pid='$id'");
        if ($cmp_id && mysqli_num_rows($cmp_id) > 0) {
            $company_ids = mysqli_fetch_assoc($cmp_id);
            $company_id = $company_ids['company_id'];
        }
    }

    $cus_id = isset($_POST['cus_id']) ? $_POST['cus_id'] : '';
    $cus_blcn = isset($_POST['blcn']) ? floatval($_POST['blcn']) : 0;
    $cus_name = isset($_POST['cus_name']) ? $_POST['cus_name'] : '';
    $invoice = isset($_POST['invoice']) ? $_POST['invoice'] : '';

    $_SESSION['customer'] = $cus_name;
    $_SESSION['customerid'] = $cus_id;
    $_SESSION['blcn'] = $cus_blcn;

    // Calculate prices with proper type handling
    $tprice = $rate * $feets * $qty;
    $percentage = ($tprice * $prstg) / 100;
    $discount = $percentage;
    $amount = $tprice - $percentage;

    // Validation
    if (empty($pname) || empty($color) || empty($size) || empty($qty) || $qty <= 0) {
        $validationerror = '<div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>Sir!</strong> Kindly Fill all the required fields correctly.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    } else {
        // Initialize cart if not exists
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Add to cart
        $_SESSION['cart'][] = array(
            "pname" => $pname,
            "color" => $color,
            "size" => $size,
            "pid" => $id,
            "rack" => $rack,
            "qty" => $qty,
            "rate" => $rate,
            "feets" => $feets,
            "prstg" => $prstg,
            "discount" => $discount,
            "amount" => $amount,
            "company_names" => $company_name,
            "date" => $date,
            "com_id" => $company_id,
            "cus_id" => $cus_id,
            "cus_name" => $cus_name,
            "invoice" => $invoice
        );
    }
}
?>





<!doctype html>

<html lang="en" class="light-theme">



<?php require_once('header.php');?>



<body>
  <style>
   table .form-control {
  
  font-size: 0.6rem;

}
  </style>


  <!--start wrapper-->

  <div class="wrapper">

    <!--start top header-->

    <?php 

         include('sidebar/sidebar.php');



     ?>

      <div class="site-main-design full-show">

        <div class="input-group mb-4 mt-2"> <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border d-none d-lg-inline-block rounded-0 p-1 text-decoration-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a>

          <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>

        <div class="row">

          <div class="col-lg-12 ">

            <!-- Row-1 -->
            <form action="" method="POST">
            <div class="custom-table p-3 mt-2">

              <div class="row d-flex justify-content-between">

                <h3 class="heading color-white">Sales Entry</h3><div id="multidata"></div>
               

                <div class="col-md-2 mt-3 custom-colum-1 text-light">
  <label for="date" class="form-label">Date:</label>
  <input 
    type="date" 
    class="form-control custom-input" 
    name="date" 
    value="<?php 
      // Keep same date after form submission
      if (isset($_SESSION['selected_date'])) {
          echo $_SESSION['selected_date'];
      } else {
          echo date('Y-m-d');
      }
    ?>"
  >
</div>


                <div class="col-md-2 mt-3 custom-colum-1 text-light">

                  <label for="company" class="form-label ">Company:</label>
              
                  <input list="browsers" autocomplete="off" name="company_name" id="company_name" class="form-control custom-input">

               <datalist id="browsers">
  
 

                    <option selected="" disabled>Select</option>

                    <?php

                     while($row=mysqli_fetch_assoc($run))

                     {?>
                     <option value="<?php echo $row['cname'] ?>"><?php echo $row['cname'] ?>-<?php echo $row['cname'] ?></option>



                     <?php }



                    ?>

</datalist>


                </div>
                 <div class="col-md-2 mt-3 custom-colum-1 text-light">

                  <label for="company" class="form-label ">Balance:</label>
              
                  <input type="text" autocomplete="off" id="comadvance" class="form-control custom-input">



                </div>

              <!-- Button trigger modal -->

             

                <!-- Buttons -->

                <div class="col-md-6 mt-5 text-dark ms-auto">

                  <button type="button" class="btn custom-btn btn-sm me-2" data-bs-toggle="modal" data-bs-target="#companyModal"> <i class="fa-solid fa-plus me-2"></i>Add Companty </button>

                  <button type="button" class="btn custom-btn btn-sm" data-bs-toggle="modal" data-bs-target="#productModal"> <i class="fa-solid fa-plus me-2"></i>Add Product </button>

                </div>

                <div  class="col-md-2 ms-auto float-right mt-3 custom-colum-1 text-light">
                  <?php
                  if(mysqli_num_rows($runserial)<1)
                  {?>
                    <input  type="text" id="sno" readonly value="1" class="form-control  custom-input" >

                 <?php }else{
                    while($data=mysqli_fetch_assoc($runserial))
                    {
                     $inv=$data['invoice']+1;
                     ?>
                      
                       <label for="serial" class="form-label">Serial:</label>
 
                   <input  type="text" id="sno" readonly value="<?php echo $inv;?>" class="form-control  custom-input" >
                   <?php }

                  }


                  

                  ?>

                  </div>
                  <div  class="col-md-2 ms-auto float-right mt-3 custom-colum-1 text-light">

                  <label for="serial" class="form-label">Quantity Available</label>

                  <input  type="text" readonly id="quantityavailable"  class="form-control  custom-input" > </div>

              </div>

              </div>
              

              <!-- Row-2 -->

            <div class="p-3 mt-2">  
              <div class="row d-flex">

                <div class="col-md-2 mt-3 custom-colum-1 text-dark">

                  <label for="invoiceNo" class="form-label">Invoice No:</label>

                  <input type="text" name="invoice" class="form-control  custom-input" id="invoiceNo"> 
                </div>

                <div class="col-md-2 mt-3 custom-colum-1 text-dark">

                  <label for="cus_Id" class="form-label">Customer Name:</label>
                  <?php 
                   $cus=$_SESSION['customer'];
                   
                  ?>

                  <input list="cus" autocomplete="off" value="<?php echo $cus; ?>" name="cus_name" id="cusname" class="form-control">

                     <datalist id="cus" >
  

                      <?php
                        while($d=mysqli_fetch_assoc($r))
                        {?>
                          <option ><?php echo $d['cname'];?></option>
                         
                      <?php  }
                      ?>
                    </datalist>

                </div>
                  
                <div class="col-md-2 mt-3 custom-colum-1 text-dark">

                  <label for="invoiceNo" class="form-label">Customer ID:</label>
                  <?php   
                   $cusid=$_SESSION['customerid'];


                   ?>
                 <input type="text" readonly name="cus_id" value="<?php echo $_SESSION['customerid'] ?? ''; ?>" class="form-control custom-input" id="cusid">
                </div>
                    <div class="col-md-2 mt-3 custom-colum-1 text-dark">

                  <label for="invoiceNo" class="form-label">Customer Balance:</label>
                
                 <?php
$cus_blcn = isset($_SESSION['blcn']) ? $_SESSION['blcn'] : '';
?>
<input type="text" readonly name="blcn" value="<?php echo $cus_blcn; ?>" class="form-control custom-input" id="blcn">

                </div>




                <div id="cusdata" ></div>
                <div class="col-md-2 ms-auto mt-3 custom-colum-1 text-dark" id="data"></div>

                <hr>


                <div class="table table-responsive custom-table table-striped">

                  <table class="table table-striped">


                    <thead class="text-light text-center">
                      <div>
                        <?php echo $validationerror; ?>
                      </div>
                      <tr>

                       

                        <th class="custom-header">

                          <label for="company" class="form-label ">Product Name:</label>

                          <input list="product" autocomplete="off" name="pname" id="pname" class="form-control table-content">
                          <datalist id="product">
                            <option selected="" disabled>Select</option>

                            <?php

                               while($row2=mysqli_fetch_assoc($run2))

                                 {?>

                                      <option value="<?php echo $row2['pname'];?>"><?php echo $row2['pname'];?></option>



                                    <?php }?>

                                 </datalist>

                        </th>

                        <th class="custom-header">

                          <label for="color" class="form-label">Color:</label>
                          <input list="color" name="color" id="colors" autocomplete="off" class="form-control table-content" >
                          <datalist id="color">
                          </datalist>
                  
                          

                         </th>

                        <th class="custom-header">

                          <label for="size" autocomplete="off" class="form-label">Size:</label>
                          <!-- <select  name="size" id="size" class="form-control table-content">

                           </select> -->
                          <input list="size"  name="size"  id="sizes" autocomplete="off"  class="form-control table-content" >
                          <datalist id="size">
                          </datalist>
                          

                        </th>

                        <th class="custom-header">

                          <label for="rack" class="form-label">Rack:</label>
                          <input readonly list="racks" autocomplete="off" name="rack" id="rack" class="form-control  table-content" >

                          <datalist id="racks"  >

                            <option selected="" disabled>Select</option>
                            <?php
                            for($i=1;$i<=250;$i++)
                            {?>
                            <option value="<?php echo $i; ?>"><?php echo $i; ?></option>

                            <?php }

                            ?>

                          

                          </datalist>

                        </th>
                        <th class="custom-header">

                          <label for="quantity" class="form-label">ID:</label>

                          <input name="id" id="id" readonly type="text" class="form-control table-content" > 
                        </th>

                   <th class="custom-header">

                          <label for="quantity" class="form-label">Feets:</label>

                          <input name="feets" type="text" class="form-control table-content" id="feets"> 
                        </th>

                        <th class="custom-header">

                          <label for="quantity" class="form-label">Quantity:</label>

                          <input name="qty" type="text" class="form-control table-content" id="quantity"> 
                        </th>

                      
                        <th class="custom-header" >
                            <label for="prstg" class="form-label">Rate:</label>

                          <input name="prate"  id="prate" type="text"  class="form-control table-content" >
                          <!-- <label for="prstg" class="form-label">Rate</label> -->
                          <input type="hidden" name="changerate" id="changerate">
                        </th>

                        <th class="custom-header">

                          <label for="prstg" class="form-label">%age:</label>

                          <input name="prstg" type="text" class="form-control table-content" id="prstg"> 
                        </th>
                        
                          <!-- <th class="custom-header" >
                            <label for="prstg" class="form-label">Discount:</label>

                          <input name="discount"  id="discount" type="text" disabled class="form-control table-content" >
                          </th> -->

                        <th class="custom-header">

                          <label for="discount" class="form-label">Discount:</label>

                          <input name="discount" disabled type="text" class="form-control table-content" id="discount"> 
                        </th>

                        <th class="custom-header">

                          <label for="amount" class="form-label">Amount:</label>

                          <input name="amount" disabled type="text" class="form-control table-content" id="amount">
                         
                        </th>

                        <th id="sprice" class="custom-header">

                          

                        
                          <input type="submit" id="submit" class="btn custom-btn" value="Submit" name="submit">
                        </th>
                      </tr>

                    </thead>

                  
                      <tr>

                        <!-- <th class="custom-header">S.No</th> -->

                        <th class="custom-header">Product Name</th>

                        <th class="custom-header">Color</th>

                        <th class="custom-header">Size</th>

                        <th class="custom-header">Rack</th>

                        <th class="custom-header">Quantity</th>

                        <!-- <th class="custom-header">Feets</th> -->

                        <th class="custom-header">Rate</th>

                        <th class="custom-header">%age</th>

                        <th class="custom-header">Discount</th>

                        <th class="custom-header">Amount</th>
                        <th class="custom-header">Action</th>
                        <th class="custom-header"></th>

                      </tr>
                      <tbody class="table-container text-center ">

                        <?php
                           if(isset($_SESSION['cart']))
                           {
                            $total=0;
                            foreach($_SESSION['cart'] as $list)
                            { $total=$total+$list['amount'];?>
                            <tr>
                              <td><?php echo $list['pname'] ?></td>
                              <td><?php echo $list['color'] ?></td>
                              <td><?php echo $list['size'] ?></td>
                              <td><?php echo $list['rack'] ?></td>
                             <td><?php echo $list['qty'] ?></td>
                             <td><?php echo $list['rate'] ?></td>
                              <td><?php echo $list['prstg'] ?></td>
                              <td><?php  echo round($list['discount'])  ?></td>
                              <td><?php echo round($list['amount']) ?></td>
                              <td><a class="btn btn-outline-danger" href="dell_single.php?pid=<?php echo $list['pid'] ?>"><i class="bi bi-trash-fill"></i></a></td>
                              <td></td>

                            <tr>
                             

                             
                           <?php
                            }?>
                      
                            <?php   }

                        ?>

                      </tbody>

                  </table>

                </div>
              </div>
            </div>

          </form>

            
            
            <form action="" method="POST">
              <div class="mt-3 mb-3" style="margin-left: 80%;">
              <p class="mt-2">
              other: <input type="text" name="others" id="others">
              </p>
              Total: <input type="text" name="totallyamount" id="totallyamount" readonly value="<?php echo isset($total) ? round($total) : 0; ?>"/>
              <p>
              Less: <input type="text" name="less" id="less" style="margin-top: 10px;"/>

              </p>
              <p>
              Receive: <input type="text" name="received" id="received" style="margin-top: 10px;"/>

              </p>
        
                 
              </div>
              <div class="mt-3 mb-3" >
                <strong>Enter CashParty Name</strong> <br>
                <input type="text" placeholder="Enter CashParty Name" name="cashparty" style="height:35px;">
              <input type="submit" id="billbtn" name="billbtn" class="btn btn-dark" value="Generate Bill">
               <input type="submit" name="hold" id="hold" class="btn btn-dark" value="HoldBill">
                   <!-- Button trigger modal -->
             <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#example">Unhold Bill</button>
            
              <div style="margin-left: 80%;">
              <input type="submit" id="submitbtn" name="submitbtn" class="btn btn-dark" value="Submit Bill">
               <a href="destroye_sale_session.php" class="btn btn-danger ">Empty Cart</a>
               </div>  </div>
            </form>
          </div>

        </div>

      </div>

    </main>




<!-- Modal -->
<?php
  $query_hold= mysqli_query($con,"SELECT DISTINCT cusname FROM hold");

?>
<div class="modal fade" id="example" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Hold Bill</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <table class="table">
         <thead>
         <th>Customer Name</th>
          <th>Action</th>
         </thead>
         <tbody>
          <?php
            while($row_hold=mysqli_fetch_assoc($query_hold))
            {?>
             <tr>
              <td><?php echo $row_hold['cusname'];?></td>
              <td><a href="unhold_bill.php?name=<?php echo $row_hold['cusname'];?>" class="btn btn-dark">Unhold</a></td>
            </tr>
               

           <?php }


          ?>
           
         </tbody>

        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
      <!-- Modal-product -->
      <form action="" method="POST">
                <div class="modal fade " id="productModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                   
                  <div class="modal-dialog ">

                    <div class="modal-content text-dark">

                      <div class="modal-header">

                        <h1 class="modal-title fs-5" id="exampleModalLabel">

                            Add Product

                          </h1>

                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                      </div>

                      <div class="modal-body justify-content-center">

                        <div class="container">

                          <form action="" method="POST">

                          <div class="row d-flex">

                            <div class="mt-1 col-6">
                              <?php
                              while($row1=mysqli_fetch_assoc($run1))
                              { $idno=$row1['pid']+1;
                                ?>
                               <label for="productId" class="form-label">Product ID:</label>

                              <input type="text" readonly class="form-control" value="<?php echo $idno;  ?>" id="companyId" name="pid">

                             <?php }

                              ?>

                               </div>

                            <div class="mt-1 col-6">

                              <label for="prodcutName" class="form-label">Name:</label>

                              <input type="text" class="form-control" id="pname" name="pname"> </div>

                           <div class="mt-1 col-6">

            <label for="companyCity" class="form-label">Color:</label>

             <input list="colors" autocomplete="off"  class="form-control" id="pcolor" name="pcolor">
                                <datalist id="colors">
                                  <option value="Shampain">Shampain</option>
                                  <option value="white">white</option>
                                  <option value="Ral">Ral</option>
                                  <option value="wood">wood</option>
                                  <option value="gray">gray</option>
                                  <option value="Black">Black</option>
                                  <option value="Brown">Brown</option>
                               </datalist>
           </div>
                            <div class="mt-1 col-6">

                              <label for="companyCity" class="form-label">Size:</label>

                             
                              <input list="sizes"  class="form-control" id="psize" name="psize">
                                <datalist id="sizes">
                                  <?php
                                   for($j=1;$j<=21;$j++)
                                   {?>
                                     <option value="<?php echo $j;?>"><?php echo $j;?></option>

                                  <?php }

                                  ?>
                                

                                </datalist>
                             </div>

                              <div class="mt-1 col-6">

                              <label for="companyCity" class="form-label">Purchase Price:</label>

                              <input type="text" class="form-control" id="pprice" name="pprice"> </div>
                               <div class="mt-1 col-6">

                              <label for="companyCity" class="form-label"> Sale Price:</label>

                              <input type="text" class="form-control" id="sprice" name="sprice"> </div>

                           
                              
                              

                            <div class="text-center mt-3">

                              <button type="submit" class="btn btn modal-btn" name="btn-product"> Add Product </button>

                            </div>

                          </div>

                          </form>

                        </div>

                      </div>

                    </div>

                  </div>

                </div>

                <!-- modal end -->

                <!-- Modal-Company -->

                <div class="modal fade" id="companyModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

                  <div class="modal-dialog">

                    <div class="modal-content modal-content text-dark">

                      <div class="modal-header">

                        <h1 class="modal-title fs-5" id="exampleModalLabel">

                            Add Company

                          </h1>

                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                      </div>

                      <div class="modal-body justify-content-center">

                        <form action="" method="POST">

                          <div class="mt-1">
                            <?php
                            while($row2=mysqli_fetch_assoc($runn2))
                            {
                              $cidno=$row2['cid']+1;?>
                               <label for="companyId" class="form-label">Company ID:</label>

                            <input type="text" readonly class="form-control" value="<?php echo $cidno; ?>" id="companyId" name="cid">

                          <?php  }

                            ?>

                            </div>

                          <div class="mt-1">

                            <label for="companyName" class="form-label">Name:</label>

                            <input type="text" class="form-control" id="cname" name="cname"> </div>

                          <div class="mt-1">

                            <label for="companyCity" class="form-label">City:</label>

                            <input type="text" class="form-control" id="ccity" name="ccity"> </div>
                              <div class="mt-1">

                            <label for="companyCity" class="form-label">Phone Num:</label>

                            <input type="number" class="form-control" id="phone" name="phone"> </div>
                              <!-- <div class="mt-1">

                            <label for="companyCity" class="form-label">Advance Payment:</label>

                            <input type="text" class="form-control" id="paidpayment" name="paidpayment"> </div> -->
                              <!-- <div class="mt-1">

                            <label for="companyCity" class="form-label">Unpaid Payment:</label>

                            <input type="text" class="form-control" id="unpaidpayment" name="unpaidpayment"> </div> -->

                          <div class="text-center mt-3">

                            <button type="submit" name="btn-company" class="btn modal-btn"> Add Company </button>

                          </div>

                        </form>

                      </div>

                    </div>

                  </div>

                </div>

                <!-- modal end -->
                   <!-- Modal-=Customer -->

                   <div class="modal fade" id="customerModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

<div class="modal-dialog">

  <div class="modal-content modal-content text-dark">

    <div class="modal-header">

      <h1 class="modal-title fs-5" id="exampleModalLabel">

          Add Customer

        </h1>

      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

    </div>

    <div class="modal-body justify-content-center">



        <div class="mt-1">

          <label for="companyId" class="form-label">Customer ID:</label>
         
         <input type="text" class="form-control" id="companyId" name="email" value="<?php echo $array['id'] ?>"> 


        
          </div>

        <div class="mt-1">

          <label for="customerName" class="form-label">Name:</label>

          <input type="text" class="form-control" id="customerName" name="customerName"> </div>

        <div class="mt-1">

          <label for="customerCity" class="form-label">City:</label>

          <input type="text" class="form-control" id="customerCity" name="customerCity"> </div>

        <div class="text-center mt-3">

          <button type="submit" class="btn modal-btn"> Add Customer </button>

        </div>

      

    </div>

  </div>

</div>

</div>

<!-- modal end -->




    <div class="overlay nav-toggle-icon"></div>

    <!--end overlay-->

    <!--Start Back To Top Button--><a href="javaScript:;" class="back-to-top"><i class='bi bi-arrow-up'></i></a>

    <!--End Back To Top Button-->

  </div>

  <!--end wrapper-->

  <div id="preloader">

    <div class="lds-facebook">

      <div></div>

      <div></div>

      <div></div>

    </div>

  </div>
  <script>

    $(document).ready(function(){
      // $('#prstg').keyup(function()
      // {
      //   $('#submit').css("background-color","#07a865");

      // });



      var sno=$('#sno').val();
      $('#invoiceNo').val(sno);
      
      var val1=$('#totallyamount').val();
      $('#others').keyup(function(){
        
        var val2=$('#others').val();
        finalval=Number(val1)+Number(val2);
        $('#totallyamount').val(finalval);

      });
      // var received=$(this).val();
      // $('#received').on('blur',function(){
       
       
      //   var tot=$('#totallyamount').val();
      //   finalamount=tot-received;
      //   $('#totallyamount').val(finalamount);

      // });

      $('#cusname').change(function(){
        var username=$('#cusname').val();
        // alert(username);

        $.ajax({
          url:'fetch_customerid.php',
          method:'POST',
          data:{username:username},
          success:function(data){
            $('#cusdata').html(data);
            var variable=$('#cidd').val();
            var blc=$('#blc').val();
            // alert(blc); 
            // alert(variable);
            $('#blcn').val(blc);
            $('#cusid').val(variable);
          }


        });

      });
      


      //BILL CODING START
    
      $('#pname').change(function(){
       var val= $('#pname').val();
      //  alert(val);
      $.ajax({
        url:"sale_color_fetch.php",
        method:"POST",
        data:{vals:val},
        success:function(data)
        {
          $("#color").html(data);
      }


      });

      $('#colors').change(function(){
        var val2=$('#colors').val();
        
        var pname= $('#pname').val();
        // alert(pname);
        $.ajax({
          url:"sale_size_fetch.php",
          method:"POST",
          data:{val2:val2,pname:pname},
          success:function(data)
          {
            $("#size").html(data);
          }


        });
      });
    

       $('#sizes').change(function(){
        var val3=$('#sizes').val();
        $('#feets').val(val3);
        var p_name= $('#pname').val();
        var p_color= $('#colors').val();

        

        $.ajax({
          url:"sale_id_fetch.php",
          method:"POST",
          data:{val3:val3,p_name:p_name,p_color:p_color},
          success:function(data)
          {
             $('#multidata').html(data);
             var val4=$('#fid').val();
            
             var val5=$('#fsprice').val();
             var val6=$('#quty').val();
             var val7=$('#frack').val();
             var val8=$('#fcompany_name').val();
             var adv=$("#advances").val();
             $('#comadvance').val(adv);
             $('#company_name').val(val8);
             $('#id').val(val4);
             $('#prate').val(val5);
             if(val6=="")
             {
              val6=0;
             }
              $('#quantityavailable').val(val6);
              $('#rack').val(val7);
          }

        });


       });
      


      });


    
      
      var feets=$('#feets').val();
      $('#quantity,#feets,#prstg').keyup(function(){
      var quantity=$('#quantity').val();
      var feets=$('#feets').val();
      var prstg=$('#prstg').val();
       var price=$('#prate').val();
       
       totalprice=quantity*feets*price;
       discount=(totalprice*prstg)/100;
       $('#discount').val(Math.round(discount));

       finalprice=totalprice-discount;
       $('#amount').val(Math.round(finalprice));



     });



     //CUSTOMER VALIDATION
     $('#message').hide();
     $('#submit').click(function(){
      var customer_name= $('#cusname').val();
    if(customer_name=='')
    {
      // $('#message').show();
      alert("Please Enter a Customer Name...");
      return false;
    }
 

     });


     $('#prstg').keyup(function(e){
        e.preventDefault();$('#submit').css('background-color', 'green');
      

        

     });
   
  
          // var =$('prate').val();
        $('#prate').keyup(function(){
        prt=$(this).val();
        // alert(prt);
        $('#changerate').val(prt);
       var productrate =$('#changerate').val();
      //  alert(productrate );
        


      });

      



     
    });

    

    
 

// $('#feets').keyup(function(){
      //     var productfeet=$('#feets').val(); 
          
      //     $('#quantity').keyup(function(){
      //   var productquantity=$('#quantity').val();
        
      //   $('#prstg').keyup(function(){
      //   var prstg=$('#prstg').val();
       
      //  var productrate= $('#prate').val();
      
        
        
      // totalprice=productrate*productquantity*productfeet;
      
     
      // productdiscount=(totalprice*prstg)/100;
      // $('#discount').val(productdiscount);

      // });

      // });

      // });
     
    
      
    
  </script>

  
<?php include('footer.php');?>


</body>



</html>

<!-- //BILL GENERATE Code -->

<?php

 if(isset($_POST['submitbtn']))
 {

   $others=intval($_POST['others']);
   $_SESSION['others']=$others;
   $received=intval($_POST['received']);
   $cashparty=$_POST['cashparty'];
   $totallyamount = intval($_POST['totallyamount']);
   $less=intval($_POST['less']);
   $totallyamount= $totallyamount - $less;  
  $remaining=$totallyamount-$received;

  foreach($_SESSION['cart'] as $itm)
  {
    $bpname=$itm['pname'];
    $bcolor=$itm['color'];
    $bsize=$itm['size'];
    $brack=$itm['rack'];
    $bpid=$itm['pid'];
    $bqty=$itm['qty'];
    $bfeets=$itm['feets'];
    $brate=intval($itm['rate']);
    $bprstg=$itm['prstg'];
    $bdiscount=$itm['discount'];
    $bamount=intval($itm['amount']);
    $bdate=$itm['date'];
    $bcus_id=$itm['cus_id'];
    $bcus_name=$itm['cus_name'];
    $bcom_id=$itm['com_id'];
    $bcompany_names=$itm['company_names'];
    $bdate=$itm['date'];
    $binvoice=$itm['invoice'];

    $insert="INSERT INTO `sales`(`com_id`,`com_name`,`cashparty`,`invoice`,`cus_id`,`pname`,`color`,`size`,`feets`,`rack`,`qty`,`pid`,
     `rate`,`age`,`discount`,`amount`,`date`,`cus_name`,`others`)VALUES('$bcom_id','$bcompany_names','$cashparty','$binvoice','$bcus_id','$bpname',
     '$bcolor','$bfeets','$bfeets','$brack','$bqty','$bpid','$brate','$bprstg','$bdiscount','$bamount','$bdate','$bcus_name','$others')";
    if(mysqli_query($con,$insert))
    {
        // return 1;
      // mysqli_query($con,"UPDATE customers SET balance=balance+$bamount WHERE cid='$bcus_id'");
      

      $update="UPDATE products SET `qty`=qty-$bqty,rack='$brack' WHERE pid='$bpid'";
      if(mysqli_query($con,$update))
      {
        if($bsize!=$bfeets)
        {
          $finalsize=$bsize-$bfeets;
        mysqli_query($con,"INSERT INTO `products`(`pname`, `color`, `size`, `sprice`, `date`, 
          `qty`, `rack`, `feet`,  `company_id`, `company_name`) VALUES ('$bpname','$bcolor','$finalsize','$brate','$bdate',
          1,'$brack','$finalsize',' $bcom_id','$bcompany_names')");
        }
      
       
       $sale_entry_query="SELECT `customer_id` FROM sales_entry WHERE customer_id='$bcus_id'";
       $run_sale_query=mysqli_query($con,$sale_entry_query);
       
      
       if(mysqli_num_rows($run_sale_query)>0)
       {
       
        $update_sale_entry="UPDATE sales_entry SET `amount`=amount+$bamount WHERE customer_id='$bcus_id'";
         mysqli_query($con,$update_sale_entry);
       }else{
        $sale_entry_date=date('Y-m-d');
        $insert_sale_entry="INSERT INTO `sales_entry`(`serial`, `customer_id`, `customer_name`,`cashparty`, `amount`, `date`) 
        VALUES ('$binvoice','$bcus_id','$bcus_name','$cashparty','$bamount','$sale_entry_date')";
        mysqli_query($con,$insert_sale_entry);
       }
       $fetch_sales= mysqli_query($con,"SELECT invoice FROM `sale_details` WHERE invoice='$binvoice'");
       if(mysqli_num_rows($fetch_sales)<=0)
       {
        $finalamount=$bamount+$others;
        mysqli_query($con,"INSERT INTO `sale_details`(`invoice`, `customer_id`,`customer_name`,`cashparty`, `discount`, `others`, `amount`,`received`,`remaining`,`less`, `date`) 
        VALUES ('$binvoice','$bcus_id','$bcus_name','$cashparty','$bdiscount','$others','$totallyamount','$received','$remaining','$less','$bdate')");

       }else{
        mysqli_query($con,"UPDATE `sale_details` SET `discount`=discount+'$bdiscount' WHERE invoice='$binvoice'");

       }
       if($remaining==0)
       {
        $bamount=0;
        $ds="Payment clear on spot,INVOICE NO .$binvoice";
    
       }else{
        $ds="INVOICE NO .$binvoice";
        // $bamount=$remaining;
       }
      //  echo $bamount;
      //  exit;
       $fetch_blc=mysqli_query($con,"SELECT balance FROM customers WHERE cname='$bcus_name' AND `status`=1");
       $row_blc=mysqli_fetch_assoc($fetch_blc);
       $adv=$row_blc['balance'];
 
     $check_customer_payment=mysqli_query($con,"SELECT id FROM customer_payments WHERE invoice='$binvoice'");
     if(mysqli_num_rows($check_customer_payment)<=0)
     {
    
     $new_pay=$adv+$bamount;
     mysqli_query($con,"INSERT INTO `customer_payments`(`cid`, `name`, `oldbalance`, `date`, `payments`, `newbalance`, `invoice`, `description`)
       VALUES ('$bcus_id','$bcus_name','$adv','$bdate','$bamount','$new_pay','$binvoice','$ds')");
     
     }else{
     mysqli_query($con,"UPDATE customer_payments SET newbalance=newbalance+'$bamount',`payments`=`payments`+'$bamount'
     WHERE invoice='$binvoice'");
     
     }
     $check_payments_details=mysqli_query($con,"SELECT id FROM customer_payments_details WHERE customer_name='$bcus_name'");
     if(mysqli_num_rows($check_payments_details)>0)
     {
       mysqli_query($con,"UPDATE customer_payments_details SET total_balance=total_balance+'$bamount' WHERE customer_name='$bcus_name'");
     }else{
       mysqli_query($con,"INSERT INTO `customer_payments_details`(`customer_id`, `customer_name`, `total_balance`) 
         VALUES ('$bcus_id','$bcus_name','$new_pay')");
     }
     mysqli_query($con,"UPDATE customers SET balance=balance+'$bamount' WHERE cid='$bcus_id'");
 
 
     

      

      }
     
      // header('location:bill.php');
    }
    echo "<script>alert('Bill Submit Successfully')</script>";
    echo "<script>window.location.href='destroye_sale_bill_session.php'</script>";



  }
 }
 


 if(isset($_POST['billbtn']))
 {
   $others=intval($_POST['others']);
   $cashparty=$_POST['cashparty'];
   $received=intval($_POST['received']);
   $totallyamount=intval($_POST['totallyamount']);
   $less=intval($_POST['less']);
   $totallyamount=$totallyamount-$less;
   $remaining=$totallyamount-$received;
   $_SESSION['others']=$others;
  foreach($_SESSION['cart'] as $itm)
  {

    $bpname=$itm['pname'];
    $bcolor=$itm['color'];
    $bsize=$itm['size'];
    $brack=$itm['rack'];
    $bpid=$itm['pid'];
    $bqty=$itm['qty'];
    $bfeets=$itm['feets'];
    $brate=intval($itm['rate']);
    $bprstg=$itm['prstg'];
    $bdiscount=$itm['discount'];
    $bamount=intval($itm['amount']);
    $bdate=$itm['date'];
    $bcus_id=$itm['cus_id'];
    $bcus_name=$itm['cus_name'];
    $bcom_id=$itm['com_id'];
    $bcompany_names=$itm['company_names'];
    $bdate=$itm['date'];
    $binvoice=$itm['invoice'];

    $insert="INSERT INTO `sales`(`com_id`,`com_name`,`cashparty`,`invoice`,`cus_id`,`pname`,`color`,`size`,`feets`,`rack`,`qty`,`pid`,
     `rate`,`age`,`discount`,`amount`,`date`,`cus_name`,`others`)VALUES('$bcom_id','$bcompany_names',' $cashparty','$binvoice','$bcus_id','$bpname',
     '$bcolor','$bfeets','$bfeets','$brack','$bqty','$bpid','$brate','$bprstg','$bdiscount','$bamount','$bdate','$bcus_name','$others')";
    if(mysqli_query($con,$insert))
    {
      // mysqli_query($con,"UPDATE customers SET balance=balance+$bamount WHERE cid='$bcus_id'");
      

      $update="UPDATE products SET `qty`=qty-$bqty,rack='$brack' WHERE pid='$bpid'";
      if(mysqli_query($con,$update))
      {
        if($bsize!=$bfeets)
        {
          $finalsize=$bsize-$bfeets;
        mysqli_query($con,"INSERT INTO `products`(`pname`, `color`, `size`, `sprice`, `date`, 
          `qty`, `rack`, `feet`,  `company_id`, `company_name`) VALUES ('$bpname','$bcolor','$finalsize','$brate','$bdate',
          1,'$brack','$finalsize',' $bcom_id','$bcompany_names')");
        }
      
       
       $sale_entry_query="SELECT `customer_id` FROM sales_entry WHERE customer_id='$bcus_id'";
       $run_sale_query=mysqli_query($con,$sale_entry_query);
       
      
       if(mysqli_num_rows($run_sale_query)>0)
       {
       
        $update_sale_entry="UPDATE sales_entry SET `amount`=amount+$bamount WHERE customer_id='$bcus_id'";
         mysqli_query($con,$update_sale_entry);
       }else{
        $sale_entry_date=date('Y-m-d');
        $insert_sale_entry="INSERT INTO `sales_entry`(`serial`, `customer_id`, `customer_name`,`cashparty`, `amount`, `date`) 
        VALUES ('$binvoice','$bcus_id','$bcus_name','$cashparty','$bamount','$sale_entry_date')";
        mysqli_query($con,$insert_sale_entry);
       }
       $fetch_sales= mysqli_query($con,"SELECT invoice FROM `sale_details` WHERE invoice='$binvoice'");
       if(mysqli_num_rows($fetch_sales)<=0)
       {
        $finalamount=$bamount+$others;
        mysqli_query($con,"INSERT INTO `sale_details`(`invoice`, `customer_id`,`customer_name`,`cashparty`, `discount`, `others`, `amount`,`received`,`remaining`,`less`, `date`) 
        VALUES ('$binvoice','$bcus_id','$bcus_name','$cashparty','$bdiscount','$others','$totallyamount','$received','$remaining','$less','$bdate')");

       }else{
        mysqli_query($con,"UPDATE `sale_details` SET `discount`=discount+'$bdiscount' WHERE invoice='$binvoice'");

       }
      

      }
      if($remaining==0)
      {
       $bamount=0;
       $ds="Payment clear on spot,INVOICE NO .$binvoice";
   
      }else{
       $ds="INVOICE NO .$binvoice";
      //  $bamount=$remaining;
      }
     
      $fetch_blc=mysqli_query($con,"SELECT balance FROM customers WHERE cname='$bcus_name' AND `status`=1");
      $row_blc=mysqli_fetch_assoc($fetch_blc);
      $adv=$row_blc['balance'];

    $check_customer_payment=mysqli_query($con,"SELECT id FROM customer_payments WHERE invoice='$binvoice'");
    if(mysqli_num_rows($check_customer_payment)<=0)
    {
  
    $new_pay=$adv+$bamount;
    mysqli_query($con,"INSERT INTO `customer_payments`(`cid`, `name`, `oldbalance`, `date`, `payments`, `newbalance`, `invoice`, `description`)
      VALUES ('$bcus_id','$bcus_name','$adv','$bdate','$bamount','$new_pay','$binvoice','$ds')");
    
    }else{
    mysqli_query($con,"UPDATE customer_payments SET newbalance=newbalance+'$bamount',`payments`=`payments`+'$bamount'
    WHERE invoice='$binvoice'");
    
    }
    $check_payments_details=mysqli_query($con,"SELECT id FROM customer_payments_details WHERE customer_name='$bcus_name'");
    if(mysqli_num_rows($check_payments_details)>0)
    {
      mysqli_query($con,"UPDATE customer_payments_details SET total_balance=total_balance+'$bamount' WHERE customer_name='$bcus_name'");
    }else{
      mysqli_query($con,"INSERT INTO `customer_payments_details`(`customer_id`, `customer_name`, `total_balance`) 
        VALUES ('$bcus_id','$bcus_name','$new_pay')");
    }
    mysqli_query($con,"UPDATE customers SET balance=balance+'$bamount' WHERE cid='$bcus_id'");


     
      // header('location:bill.php');
    }
    echo "<script>window.location.href='bill.php'</script>";


  }
 }

if(isset($_POST['hold']))
{
   foreach($_SESSION['cart'] as $value)
   {
      $pdname=$value['pname'];
      $pdcolor=$value['color'];
      $pdsize=$value['size'];
      $pdid=$value['pid'];
      $pdrack=$value['rack'];
      $pdqty=$value['qty'];
      $pdrate=$value['rate'];
      $pdfeets=$value['feets'];
      $pdprstg=$value['prstg'];
      $pddiscount=$value['discount'];
      $pdamount=$value['amount'];
      $pdcomname=$value['company_names'];
      $pddate=$value['date'];
      $pdcomid=$value['com_id'];
      $pdcusid=$value['cus_id'];
      $pdcusname=$value['cus_name'];
      $pdinvoice=$value['invoice'];

      mysqli_query($con,"INSERT INTO `hold`(`product`, `color`, `size`, `pid`, `rack`, `qty`, `rate`, `feet`, `prstg`, `discount`, `amount`, `comname`, `date`, `comid`, `cusid`, `cusname`, `invoice`)
       VALUES ('$pdname','$pdcolor','$pdsize','$pdid','$pdrack','$pdqty','$pdrate','$pdfeets','$pdprstg','$pddiscount','$pdamount','$pdcomname','$pddate','$pdcomid','$pdcusid','$pdcusname','$pdinvoice')");
 
  
   }
   echo "<script>alert('Bill Hold Successfully')</script>";
   unset($_SESSION['cart']);
   echo "<script>window.lacation.href='salesEntry.php'</script>";
}



?>