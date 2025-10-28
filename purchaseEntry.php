<?php
session_start();
require_once('config/connection.php');

$validationerror = "";
$totallyamount = 0;
$_SESSION['company_name'] = '';

if (!isset($_SESSION['id'])) {
  header('Location:index.php');
  exit;
}

// Date Handling (Fix for your issue)
if (isset($_POST['date'])) {
  $_SESSION['selected_date'] = $_POST['date']; // Store selected date in session
}

// If session has a date → use it; else show today's date
$selected_date = $_SESSION['selected_date'] ?? date('Y-m-d');

// Convert to display format dd-mm-yyyy
$display_date = date('d-m-Y', strtotime($selected_date));

// FETCH LAST IDS
$fet1 = "SELECT `pid` FROM products ORDER BY `pid` DESC LIMIT 1";
$run1 = mysqli_query($con, $fet1);
$fet2 = "SELECT `cid` FROM companies ORDER BY `cid` DESC LIMIT 1";
$runn2 = mysqli_query($con, $fet2);

// FETCH SERIAL NUMBER 
$fetchserial = "SELECT `invoice` FROM `purchase` ORDER BY `invoice` DESC LIMIT 1";
$runserial = mysqli_query($con, $fetchserial);

// FETCH COMPANY 
$sql = "SELECT `cid`,`cname` FROM `companies` WHERE `status`=1";
$run = mysqli_query($con, $sql);

// FETCH PRODUCT
$sql2 = "SELECT DISTINCT `pname` FROM `products`";
$run2 = mysqli_query($con, $sql2);

// ADD NEW COMPANY
if (isset($_POST['btn-company'])) {
  $cid = $_POST['cid'];
  $cname = $_POST['cname'];
  $ccity = $_POST['ccity'];
  $phone = $_POST['phone'];
  $paidpayment = 0;
  $com_date = date('Y-m-d');

  if (empty($cid) || empty($cname) || empty($ccity)) {
    echo "<script>alert('Kindly Fill all the Fields');</script>";
  } else {
    $ins = "INSERT INTO `companies`(`cid`, `cname`, `ccity`, `date`, `phone`, `advance`) 
            VALUES ('$cid','$cname','$ccity','$com_date','$phone','$paidpayment')";
    if (mysqli_query($con, $ins)) {
      echo "<script>alert('Company Added Successfully');</script>";
      echo "<script>window.location.href='purchaseEntry.php'</script>";
    } else {
      echo "<script>alert('Fail to Add Company');</script>";
    }
  }
}

// ADD NEW PRODUCT
if (isset($_POST['btn-product'])) {
  $pid = $_POST['pid'];
  $pname = $_POST['pname'];
  $pcolor = $_POST['pcolor'];
  $psize = $_POST['psize'];
  $pprice = $_POST['pprice'];
  $sprice = $_POST['sprice'];
  $p_date = date('Y-m-d');

  if (empty($pid) || empty($pname) || empty($pcolor) || empty($psize) || empty($sprice)) {
    echo "<script>alert('Kindly Fill all the Fields');</script>";
  } else {
    $ins = "INSERT INTO `products`(`pid`, `pname`, `color`, `size`,`pprice`, `sprice`,`qty`,`feet`,`rack`,`date`)
            VALUES ('$pid','$pname','$pcolor','$psize','$pprice','$sprice',0,'$psize',0,'$p_date')";
    if (mysqli_query($con, $ins)) {
      echo "<script>alert('Product Added Successfully');</script>";
      header("Location:purchaseEntry.php");
      exit;
    } else {
      echo "<script>alert('Fail to Add Product');</script>";
    }
  }
}

// ADD PURCHASE RECORD
if (isset($_POST['btn-purchase'])) {
  $date = $_POST['date'];
  $_SESSION['selected_date'] = $date; // Save latest selected date again
  $invoice = $_POST['invoice'];
  $cname = $_POST['company_name'];
  $_SESSION['company_name'] = $cname;

  $slc_c = "SELECT cid FROM companies WHERE cname='$cname'";
  $run_c = mysqli_query($con, $slc_c);
  while ($r = mysqli_fetch_assoc($run_c)) {
    $cid = $r['cid'];
  }

  $pname = $_POST['pname'];
  $serial = $_POST['serial'];
  $color = $_POST['color'];
  $size = $_POST['size'];
  $productid = $_POST['id'];
  $rack = $_POST['rack'];
  $qty = $_POST['qty'];
  $rate = $_POST['rate'];
  $prstg = $_POST['prstg'];
  $discount = $_POST['discount'];
  $amount = $_POST['amount'];
  $totalamount = $amount + $discount;
  
  // Feet automatically takes size value
  $feet = $size;

  if (empty($pname) || empty($color) || empty($size) || empty($rack) || empty($qty) || empty($rate)) {
    $validationerror = '<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <strong>Error!</strong> Kindly Fill all the fields.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
  } else {
    $_SESSION['carts'][] = array(
      "date" => $date,
      "invoice" => $invoice,
      "cid" => $cid,
      "cname" => $cname,
      "serial" => $serial,
      "pname" => $pname,
      "color" => $color,
      "size" => $size,
      "feet" => $feet, // Added feet field
      "productid" => $productid,
      "rack" => $rack,
      "qty" => $qty,
      "rate" => $rate,
      "prstg" => $prstg,
      "discount" => $discount,
      "amount" => $amount,
      "totalamount" => $totalamount
    );
  }
}

// FETCH PURCHASE
$fetch = "SELECT * FROM `purchase` WHERE `status`=1";
$exe = mysqli_query($con, $fetch);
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

            <!-- <input type="text" class="form-control rounded-0 border-0" placeholder="Search For Client">  -->
            <a href="#" id="menu-open-close" data-bs-target="#sidebar" data-bs-toggle="collapse" class="border rounded-0 p-1 text-decoration-none d-lg-none"><i class="bi bi-list bi-lg py-2 p-1"></i> Menu</a> </div>

          <div class="row">

            <div class="col-lg-12 ">

              <div class="custom-table p-3 mt-2">
              <form action="" method="POST">


                <div class="row d-flex justify-content-between">

                  <h3 class="heading text-light">Purchase Entry</h3><div id="iddata"></div>
                  <div class="comp"></div>

                <!-- Date Field -->
    <div class="col-md-2 mt-3 custom-colum-1 text-dark">
      <label for="date" class="form-label text-light">Date:</label>
      <input 
        type="date" 
        name="date" 
        id="date" 
        class="form-control custom-input"
        value="<?php echo $selected_date; ?>"
      >
    </div>

                  <div class="  col-md-2 mt-3 custom-colum-1 text-dark">
                    

                    <label for="company" class="form-label text-light">Company:</label>
                    <input list="cids" autocomplete="off" value="<?php echo  $_SESSION['company_name']; ?>" name="company_name" id="company_name" class="form-control custom-input" >

                    <datalist  id="cids">



                      <option selected="" disabled>Select</option>

                      <?php

                      while($row=mysqli_fetch_assoc($run))

                      {
                        
                        ?>
                      <option value="<?php echo $row['cname']?>"><?php echo $row['cid'] ?>-<?php echo $row['cname'] ?></option>



                      <?php }



                      ?>

                    </datalist>
                    


                  </div>
                  <div class="  col-md-2 mt-3 custom-colum-1 text-dark">
                    

                    <label for="company" class="form-label text-light">Balance:</label>
                    <input type="text" autocomplete="off"   id="combalance" class="form-control custom-input" >



                  </div>
                
                  
                  <!-- Buttons -->

  <div class="col-md-6 mt-5 text-dark ms-auto">

  <button type="button" class="btn custom-btn btn-sm me-2" data-bs-toggle="modal" data-bs-target="#companyModal"> <i class="fa-solid fa-plus me-2"></i>Add Companty </button>

  <button type="button" class="btn custom-btn btn-sm" data-bs-toggle="modal" data-bs-target="#productModal"> <i class="fa-solid fa-plus me-2"></i>Add Product </button>

  </div>

                

                </div>

              

                <!-- Row-2 -->

                <div class="row d-flex" id='com_id'>

                  
          <div id="advbalance"></div>
                  <div class="col-md-2 mt-3 custom-colum-1 text-dark">
                  

                    <label for="invoiceNo"  class="form-label text-light">Invoice No:</label>

                    <input   type="text" name="invoice" class="form-control  custom-input"   id="invoiceNo"> 
                    
                  </div>
                  <!-- <div style="margin-right: 130px;" class="col-md-2 ms-auto mt-3 custom-colum-1 text-dark" id="serial"> -->
                
                <div class="col-md-2 ms-auto float-right mt-3 custom-colum-3 text-dark" >
                  <?php
                  if(mysqli_num_rows($runserial)<1)
                  {?>
                  <label for="serial" class="form-label text-light">Serial:</label>
                <input readonly type="number" id="sno" name="serial" class="form-control custom-input"  value="1">
                <label for="serial" class="form-label text-light"> Quantity:</label>
                <input readonly type="number" id="pquantity"  class="form-control custom-input" >

                <?php  }else{
                  while($serialno=mysqli_fetch_assoc($runserial))
                  {
                    $sno=$serialno['invoice']+1;
                    ?>
                    
                  <label for="serial" class="form-label text-light">Serial:</label>
                <input readonly type="number" name="serial" id="sno" class="form-control custom-input"  value="<?php echo $sno;?>">
                <label for="serial" class="form-label text-light"> Quantity:</label>
                <input readonly type="number" id="pquantity" value="0" class="form-control custom-input" >
                <!-- <label for="serial" class="form-label "> Companyid:</label>
                <input readonly type="number" name="company_id" id="company_id" value="0" class="form-control custom-input" >
                <label for="serial" class="form-label "> Balance:</label>
                <input readonly type="number" name="advance" id="advance" value="0" class="form-control custom-input" > -->
              </div> 

                  <?php } }
                  ?>
                
              </div>

                

                    

                  

                </div>
            

                <hr>

                <div>
                  <?php echo $validationerror;?>
                </div>
                <div class="table table-responsive custom-table table-striped " >

                  <table class="table table-striped ">

                    <!-- <tbody>

                      <tr> </tr>

                    </tbody> -->

                    <thead class="text-dark text-center">

                      <tr>
                        <tr id="ajaxdata"></tr>

                        <!-- <th>

                          <label for="sNo" class="form-label">S.No:</label>

                          <input type="number" name="sno" class="form-control table-content" id="sNo"> </th> -->

                        <th class="custom-header">

                          <label for="company" class="form-label text-light">Product Name:</label>
                          <input list="pnames" autocomplete="off" name="pname" id="pname" class="form-control  table-content" >

                          <datalist  id="pnames" >

                            <option selected="" disabled>Select</option>

                            <?php

                              while($row2=mysqli_fetch_assoc($run2))

                                {?>

                                      <option value="<?php echo $row2['pname'];?>"><?php echo $row2['pname'];?></option>



                                    <?php }?>

                            

                          </datalist>

                        </th>
                        <th   class="custom-header">
                        <label for="color" class="form-label text-light ">Color:</label>
                        <input list="colorsdata" name="color" id="colordata"  autocomplete="off" name="color"  class="form-control table-content">

                        <datalist id="colorsdata">

                        </datalist>

                          <!-- <select name="color" id="colordata"  autocomplete="off" name="color"  class="form-control table-content"></select> -->



  </th>

  <th   class="custom-header">

  <label for="size" class="form-label text-light">Size:</label>
  <input list="sizes" name="size" class="form-control table-content" id="size"  autocomplete="off" >

  <datalist id="sizes">

  </datalist>
  <!-- <select name="size" class="form-control table-content" id="size">

  </select> -->
      <th class="custom-header">
      <label for="feet" class="form-label text-light">Feet:</label>
      <input type="text" readonly name="feet" class="form-control table-content" id="feet">
    </th>
  </th>
  <th class="custom-header">

  <label for="id" class="form-label text-light">ID</label>
  <input type="text" readonly name="id" class="form-control table-content" id="id">
  </th>
  <th class="custom-header">

                          <label for="rack" class="form-label text-light">Rack:</label>
                          <input list="racks" autocomplete="off"  name="rack" id="rack" class="form-control  table-content" >

                          <datalist id="racks"  >
                          <?php
                            for($i=0;$i<=250;$i++)
                            {?>
                                  <option value="<?php echo $i ?>"><?php echo $i?></option>
                            <?php }

                            ?>
                          </datalist>

                        </th>
  <th class="custom-header">

  <label for="rate" class="form-label text-light">Rate:</label>
  <input name="rate" autocomplete="off" type="text" class="form-control table-content" id="rate" value="<?php echo isset($row['sprice']) ? $row['sprice'] : ''; ?>">


                        
                        
                        
                        <th class="custom-header">

                          <label for="quantity" class="form-label text-light">Quantity:</label>

                          <input name="qty" autocomplete="off"   type="text" class="form-control table-content" id="quantity"> </th>

                        <!-- <th class="custom-header">

                          <label for="feets" class="form-label">Feets:</label>

                          <input name="feet"  type="text" class="form-control table-content" id="feets"> </th> -->

                      

                        <th class="custom-header">

                          <label for="prstg" class="form-label text-light">%age:</label>

                          <input name="prstg"  type="text" class="form-control table-content" id="prstg"> </th>

                        <th class="custom-header">

                          <label for="discount" class="form-label text-light">Discount:</label>

                          <input name="discount" readonly  type="text" class="form-control table-content" id="discount"> </th>

                        <th class="custom-header">

                          <label for="amount" class="form-label text-light">Amount:</label>

                          <input name="amount" readonly type="text" class="form-control table-content" id="amount"> </th> 

                          <th class="custom-header">

                      

                          <input  type="submit" name="btn-purchase" id="submit" class="btn custom-btn"> </th>

                      </tr>

                    </thead>

                

                    <tbody class="table-container text-center ">

                      <tr>

                      

                        <th class="custom-header">Product Name</th>

                        <th class="custom-header">Color</th>

                        <th class="custom-header">Size</th>
                        <th class="custom-header">Feet</th>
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

                      

                        <?php 

                      foreach($_SESSION['carts'] as $arr){
                        $totallyamount=$totallyamount+$arr['amount'];
                        ?>

                        <tr>

                        

                          <td><?php echo $arr['pname'];?></td>

                          <td><?php echo $arr['color'];?></td>

                          <td><?php echo $arr['size'];?></td>
                          <td><?php echo $arr['feet'];?></td> 
                          <td><?php echo $arr['rack'];?></td>

                          <td><?php echo $arr['qty'];?></td>
                        

                          

                          <td><?php echo $arr['rate'];?></td>

                          <td><?php echo $arr['prstg'];?></td>

                          <td><?php echo round($arr['discount']); ?></td>

                        

                          <td><?php echo round($arr['amount']);?></td>
                          <td><a href="dell_single_purchase.php?pcode=<?php echo $arr['productid'];?>" class="btn btn-outline-danger"><i class="bi bi-trash-fill"></i></a></td>
                          <td></td>

                        </tr>





                      <?php  }



                        ?>

                      

                        

                        

                      

                    

                      

                    </tbody>

                  </table>
                  

                </div>

              </form>
              <form action="" method="POST">
                  <div class="mt-3 mb-3 text-danger" style="margin-left: 80%;">
                    <p class="">
                    other:<input type="text" name="others" id="others" />
                    </p>
                    Total:<input type="text" readonly class="from-control mt-2 " name="totallyamount" value="<?php echo round($totallyamount); ?>" id="totallyamount"> 

                  </div>

              </div>
              
              <div class="mt-3 mb-3" style="margin-left: 80%;">
              <input type="submit" id="billbtn" name="billbtn" class="btn btn-dark" value=" Submit">
                <a href="destroye_purchase_session.php" class="btn custom-btn">Empty Cart</a>
              </div>
              </form>

            </div>

          </div>

        </div>
        <!-- Modal-product -->

        <div class="modal fade " id="productModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

  <div class="modal-dialog ">

    <div class="modal-content text-dark">

      <div class="modal-header" >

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
              while($ppid=mysqli_fetch_assoc($run1))
              { $ppidno=$ppid['pid']+1;?>
                  <label for="productId" class="form-label">Product ID:</label>

              <input type="text" readonly class="form-control" value="<?php echo $ppidno; ?>" id="companyId" name="pid">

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
                <option value="<?php echo $j; ?>"><?php echo $j; ?></option>

              <?php  }

                ?>

              </datalist>
            </div>

          
            <div class="mt-1 col-6">

              <label for="companyCity" class="form-label">Purchase Price:</label>

              <input type="text" class="form-control" id="pprice" name="pprice"> </div>

            <div class="mt-1 col-6">

              <label for="companyCity" class="form-label">Sale Price:</label>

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
              while($pcid=mysqli_fetch_assoc($runn2))
              { $pcidno=$pcid['cid']+1; ?>
              
            <label for="companyId" class="form-label">Company ID:</label>

            <input type="text" class="form-control" readonly value="<?php echo $pcidno; ?>" id="companyId" name="cid"> 


            <?php }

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

                              <input type="text" class="form-control" id="paidpayment" name="paidpayment"> </div>
                                <div class="mt-1">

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

        <form action="/action_page.php">

          <div class="mt-1">

            <label for="companyId" class="form-label">Customer ID:</label>

            <input type="text" class="form-control" id="companyId" name="email"> </div>

          <div class="mt-1">

            <label for="customerName" class="form-label">Name:</label>

            <input type="text" class="form-control" id="customerName" name="customerName"> </div>

          <div class="mt-1">

            <label for="customerCity" class="form-label">City:</label>

            <input type="text" class="form-control" id="customerCity" name="customerCity"> </div>

          <div class="text-center mt-3">

            <button type="submit" class="btn modal-btn"> Add Customer </button>

          </div>

        </form>

      </div>

    </div>

  </div>

  </div>

  <!-- modal end -->





      </main>



      <div class="overlay nav-toggle-icon"></div>

      <!--end overlay-->

      <!--Start Back To Top Button--><a href="javaScript:;" class="back-to-top"><i class='bi bi-arrow-up'></i></a>

      <!--End Back To Top Button-->

    </div>

    <!--end wrapper-->

    

    <?php include('footer.php');?>





<script>
$(document).ready(function(){
    
    // Size تبدیل ہونے پر Feet میں آٹومیٹک ویلیو ڈالیں
    $('#size').change(function(){
        var sizeValue = $(this).val();
        $('#feet').val(sizeValue);
    });
    
    // Size کی بورڈ سے تبدیل ہونے پر بھی
    $('#size').keyup(function(){
        var sizeValue = $(this).val();
        $('#feet').val(sizeValue);
    });

    // پرانے کوڈ
    onload(function(){
        $('#pname').focus();
    });

    $('#submit').click(function() {
        var company_name = $('#company_name').val();
        if(company_name == '') {
            alert('Please Enter a Company Name')
            return false;
        }
    });
    
    var sno = $('#sno').val();
    $('#invoiceNo').val(sno);

    $('#quantity,#feets,#prstg,#rate').keyup(function(){
        var quantity = $('#quantity').val();
        var feets = $('#size').val(); // Size سے feet لے رہے ہیں
        var prstg = $('#prstg').val();
        var price = $('#rate').val();
        
        totalprice = quantity * feets * price;
        discount = (totalprice * prstg) / 100;
        $('#discount').val(Math.round(discount));

        finalprice = totalprice - discount;
        $('#amount').val(Math.round(finalprice));
    });

    $('#pname').change(function(){
        var product_name = $('#pname').val();
        $.ajax({
            url: 'purchasebillajax.php',
            method: 'POST',
            data: {product_name: product_name},
            success: function(data) {
                $('#colorsdata').html(data);
            }
        });
    });

    $('#colordata').change(function(){
        var colorcode = $('#colordata').val();
        var empty = "";
        if(colorcode == '') {
            $('#size').val(empty);
            $('#feet').val(empty); // Feet بھی کلئیر کریں
        }
        
        var product = $('#pname').val();
        $.ajax({
            url: "fetchsize.php",
            method: "POST",
            data: {product: product, colorcode: colorcode},
            success: function(data){
                $('#sizes').html(data);
            }
        });
    });

    $('#size').change(function(){
        var psize = $('#size').val();
        // Size تبدیل ہونے پر Feet میں ویلیو ڈالیں
        $('#feet').val(psize);
        
        var pcolor = $('#colordata').val();
        var pproduct = $('#pname').val();

        $.ajax({
            url: "fetchid.php",
            method: "POST",
            data: {pproduct: pproduct, pcolor: pcolor, psize: psize},
            success: function(data){
                $('#iddata').html(data);
                val1 = $('#fid').val();
                val2 = $('#fsprice').val();

                $('#rate').val(val2);
                $('#id').val(val1);
                val3 = $('#quty').val();
                
                if(val3 == "") {
                    val3 = 0;
                }
                $('#pquantity').val(val3);
                val4 = $('#frack').val();
                $('#rack').val(val4);
            }
        });
    });

    var value1 = $('#totallyamount').val();
    $('#others').keyup(function(){
        var value2 = $('#others').val();
        finalval = Number(value1) + Number(value2);
        $('#totallyamount').val(finalval);
    });

    $("#company_name").change(function(){
        var comname = $("#company_name").val();
        $.ajax({
            url: "fetch_company_balance.php",
            method: "POST",
            data: {companyname: comname},
            success: function(data) {
                $('#advbalance').html(data);
                var adv = $('#advances').val();
                $('#combalance').val(adv);
            }
        });
    });

    $('#prstg').keyup(function(e) {
        e.preventDefault(e);
        $('#submit').css('background-color', 'green');
    });
});
</script>


  </body>



  </html>

  <?php
  if(isset($_POST['billbtn']))
  {
    $others=intval($_POST['others']);
    $totallyamount=intval($_POST['totallyamount'])-$others;
    foreach($_SESSION['carts'] as $list)
    {

  $bpname=$list['pname'];
  $bcolor=$list['color'];
  $bsize=$list['size'];
  $bfeet = $list['feet']; // Feet کی ویلیو
  $brack=$list['rack'];

  $brate=intval($list['rate']);
  $bproductid=$list['productid'];
  $bqty=$list['qty'];
  $bprstg=$list['prstg'];
  $bdiscount=$list['discount'];
  $bamount=intval($list['amount']);
  $bcompany_id=$list['cid'];
  $bserial=$list['serial'];
  $binvoice=$list['invoice'];
  $bdate=$list['date'];
  $btotalamount=intval($list['totalamount']);
  $bcname=$list['cname'];

  $fetchproduct="SELECT qty FROM products WHERE pid='$bproductid'";
  $run_fetchproducts=mysqli_query($con,$fetchproduct);
  while($fetchrow=mysqli_fetch_assoc($run_fetchproducts))
  {
    $quantity=$fetchrow['qty'];
  }
  // $bpcode=$list['pcode'];
  // $bpcode=$list['pcode'];
  // $fbamount=$bamount-$others;
  $totqty=$bqty+$quantity;

      $ins="INSERT INTO `purchase`(`pname`, `color`, `size`, `feet`, `rack`, `qty`,`totqty`, `rate`, `age`,
      `discount`, `amount`, `company_id`, `invoice`, `date`, `serial`, `productid`, `totalamount`, `others`,`company_name`)
        VALUES ('$bpname','$bcolor','$bsize', '$bfeet', '$brack','$bqty','$totqty','$brate','$bprstg','$bdiscount','$bamount','$bcompany_id',
        '$binvoice','$bdate','$bserial','$bproductid','$btotalamount','$others','$bcname')";
      if(mysqli_query($con,$ins))
      {
        $fetch_blc=mysqli_query($con,"SELECT advance FROM companies WHERE cname='$bcname' AND `status`=1");
        $row_blc=mysqli_fetch_assoc($fetch_blc);
        $adv=$row_blc['advance'];
    
        $check_company_payment=mysqli_query($con,"SELECT id FROM company_payments WHERE invoice='$binvoice'");
          if(mysqli_num_rows($check_company_payment)<=0)
          {
            $ds="INVOICE NO .$binvoice";
            $new_pay=$adv+$bamount;
            mysqli_query($con,"INSERT INTO `company_payments`(`cid`, `name`, `balance`, `date`, `newpayment`, `newbalance`, `invoice`,`stock_value`,`description`)
            VALUES ('$bcompany_id','$bcname','$adv','$bdate','$bamount','$new_pay','$binvoice','$totallyamount','$ds')");
          
          }else{
            mysqli_query($con,"UPDATE company_payments SET newbalance=newbalance+$bamount,`newpayment`=`newpayment`+'$bamount'
            WHERE invoice='$binvoice'");
          
          }
      


        $finalamount=$bamount+$others;
        $purchase_details=mysqli_query($con,"SELECT `invoice_no` FROM `purchase_details` WHERE invoice_no='$binvoice'");
      
      if(mysqli_num_rows($purchase_details)>0)
      {
      
        // echo "<script>alert($binvoice)</script>";
        mysqli_query($con,"UPDATE purchase_details SET total_amount=total_amount+$bamount,
        discount=discount+$bdiscount WHERE invoice_no='$binvoice'");
        
      }else{
    


  mysqli_query($con,"INSERT INTO `purchase_details`(`invoice_no`, `company_id`, `total_amount`, `discount`, `others`, `date`) VALUES 
  ('$binvoice','$bcompany_id','$finalamount','$bdiscount','$others','$bdate')");
      }



        $upd = "UPDATE products SET qty=qty+$bqty, feet='$bfeet', rack='$brack', company_id='$bcompany_id', `company_name`='$bcname' WHERE pid='$bproductid'";
        if(mysqli_query($con,$upd))
        {
        //  echo $bproductid;
          $purchas_entry_query="SELECT `pcode` FROM `purchase_entry`  WHERE pcode='$bproductid' AND `status`=1";
          $run_purchase_entry=mysqli_query($con,$purchas_entry_query);
        
          if(mysqli_num_rows($run_purchase_entry)>0)
          {
            // echo $bqty;
            
          $update_purchase_entry="UPDATE `purchase_entry` SET `qty`=qty+$bqty WHERE pcode='$bproductid'";
            mysqli_query($con,$update_purchase_entry);
          }else{
            $purchase_entry_date=date('Y-m-d');
            $insert_purchase_entry = "INSERT INTO `purchase_entry`(`pcode`, `pname`, `companyname`,`companyid`, `color`, `size`, `feet`, `rack`, `qty`,`date`,`status`)
                 VALUES ('$bproductid','$bpname','$bcname','$bcompany_id','$bcolor','$bsize','$bfeet','$brack','$bqty','$purchase_entry_date',1)";
            mysqli_query($con,$insert_purchase_entry);
          }
          $check_payments_details=mysqli_query($con,"SELECT id FROM company_payments_details WHERE company_name='$bcname'");
          if(mysqli_num_rows($check_payments_details)>0)
          {
            mysqli_query($con,"UPDATE company_payments_details SET total_balance=total_balance+'$bamount' WHERE company_name='$bcname'");
          }
          else{
            mysqli_query($con,"INSERT INTO `company_payments_details`(`company_id`, `company_name`, `total_balance`) 
              VALUES ('$bcompany_id','$bcname','$new_pay')");
          }
          mysqli_query($con,"UPDATE companies SET advance=advance+'$bamount' WHERE cid='$bcompany_id'");

        
        
        
          echo "<script>
          alert('Data Inserted Successfully')
          </script>";
          echo "

          <script>window.location.href='destroye_purchase_session.php'</script>

          ";
        }
      
      } else{
        echo "<script>
        alert('Fail')
        </script>";

      }
    }

  }



  ?>`