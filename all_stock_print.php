
<?php
 session_start();
 require_once('config/connection.php');

 if(!isset($_SESSION['id']))

 {

   header('Location:index.php');

 }
 $others=$_SESSION['others'];
$grandstockvalue ="0";
 if(isset($_SESSION['cart']))
 {
    $cart = $_SESSION['cart'];
    unset($_SESSION['cart']);
    // print_r($_SESSION);exit;
 }

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>bill</title>
</head>
<style>
    /* -------------------------------------
    GLOBAL
    A very basic CSS reset
    ------------------------------------- */
* {
    margin: 0;
    padding: 0;
    font-family: "Helvetica Neue", "Helvetica", Helvetica, Arial, sans-serif;
    box-sizing: border-box;
    font-size: 14px;
}

img {
    max-width: 100%;
}

body {
    -webkit-font-smoothing: antialiased;
    -webkit-text-size-adjust: none;
    width: 100% !important;
    height: 100%;
    line-height: 1.6;
}

/* Let's make sure all tables have defaults */
table td {
    vertical-align: top;
}

/* -------------------------------------
    BODY & CONTAINER
------------------------------------- */
body {
    background-color: #f6f6f6;
}

.body-wrap {
    background-color: #f6f6f6;
    width: 100%;
}

.container {
    display: block !important;
    max-width: 600px !important;
    margin: 0 auto !important;
    /* makes it centered */
    clear: both !important;
}

.content {
    max-width: 600px;
    margin: 0 auto;
    display: block;
    padding: 20px;
}

/* -------------------------------------
    HEADER, FOOTER, MAIN
------------------------------------- */
.main {
    background: #fff;
    border: 1px solid #e9e9e9;
    border-radius: 3px;
}

.content-wrap {
    padding: 20px;
}

.content-block {
    padding: 0 0 3px;
}

.header {
    width: 100%;
    margin-bottom: 20px;
}

.footer {
    width: 100%;
    clear: both;
    color: #999;
    padding: 20px;
}
.footer a {
    color: #999;
}
.footer p, .footer a, .footer unsubscribe, .footer td {
    font-size: 12px;
}

/* -------------------------------------
    TYPOGRAPHY
------------------------------------- */
h1, h2, h3 {
    font-family: "Helvetica Neue", Helvetica, Arial, "Lucida Grande", sans-serif;
    color: #000;
    margin: 40px 0 0;
    line-height: 1.2;
    font-weight: 400;
}

h1 {
    font-size: 32px;
    font-weight: 500;
}

h2 {
    font-size: 24px;
}

h3 {
    font-size: 18px;
}

h4 {
    font-size: 14px;
    font-weight: 600;
}

p, ul, ol {
    margin-bottom: 10px;
    font-weight: normal;
}
p li, ul li, ol li {
    margin-left: 5px;
    list-style-position: inside;
}

/* -------------------------------------
    LINKS & BUTTONS
------------------------------------- */
a {
    color: #1ab394;
    text-decoration: underline;
}

.btn-primary {
    text-decoration: none;
    color: #FFF;
    background-color: #1ab394;
    border: solid #1ab394;
    border-width: 5px 10px;
    line-height: 2;
    font-weight: bold;
    text-align: center;
    cursor: pointer;
    display: inline-block;
    border-radius: 5px;
    text-transform: capitalize;
}

/* -------------------------------------
    OTHER STYLES THAT MIGHT BE USEFUL
------------------------------------- */
.last {
    margin-bottom: 0;
}

.first {
    margin-top: 0;
}

.aligncenter {
    text-align: center;
}

.alignright {
    text-align: right;
}

.alignleft {
    text-align: left;
}

.clear {
    clear: both;
}

/* -------------------------------------
    ALERTS
    Change the class depending on warning email, good email or bad email
------------------------------------- */
.alert {
    font-size: 16px;
    color: #fff;
    font-weight: 500;
    padding: 20px;
    text-align: center;
    border-radius: 3px 3px 0 0;
}
.alert a {
    color: #fff;
    text-decoration: none;
    font-weight: 500;
    font-size: 16px;
}
.alert.alert-warning {
    background: #f8ac59;
}
.alert.alert-bad {
    background: #ed5565;
}
.alert.alert-good {
    background: #1ab394;
}

/* -------------------------------------
    INVOICE
    Styles for the billing table
------------------------------------- */
.invoice {
    margin: 40px auto;
    text-align: left;
    width: 100%;
}
.invoice td {
    padding: 5px 5px;
}
.invoice .invoice-items {
    width: 100%;
}
.invoice .invoice-items td {
    border-top: #eee 1px solid;
}
.invoice .invoice-items .total td {
    border-top: 2px solid #333;
    border-bottom: 2px solid #333;
    font-weight: 700;
}
.invoice-items  th{
    padding:5px 5px;
}
th {
    margin: 10px;
    padding: 5px;
  }
/* -------------------------------------
    RESPONSIVE AND MOBILE FRIENDLY STYLES
------------------------------------- */
@media only screen and (max-width: 640px) {
    h1, h2, h3, h4 {
        font-weight: 600 !important;
        margin: 20px 0 5px !important;
    }

    h1 {
        font-size: 22px !important;
    }

    h2 {
        font-size: 18px !important;
    }

    h3 {
        font-size: 16px !important;
    }

    .container {
        width: 100% !important;
    }

    .content, .content-wrap {
        padding: 10px !important;
    }

    .invoice {
        width: 100% !important;
    }
    th {
    margin: 10px;
    padding: 10px;
  }
}
</style>
<body>
    <div class="body-wrap">
        <div class="container" width="600">
            <div class="content">
                <table width="100%" cellpadding="0" cellspacing="0">
                    <tbody>
                        <tr>
                            <td class="content-block" colspan="3">
                                <h2 style="text-align:center; font-weight: 700;">Abid & Company</h2>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3" class="content-block">
                                <table class="invoice">
                                    <tbody>
                                        <tr>
                                           <h3>All Staff Ledger</h3>
                                        </tr>
                                        <tr>
                                            <td>
                                                <table cellpadding="0" cellspacing="0">
                                                    
                                                        <thead >
                                                            
                                                             <th>Sr no</th>
                                                              <th>Product Name</th>
                                                                <th>Size </th>
                                                                <th>color</th>
                                                                <th>Rack</th>
                                                                <!-- <th>Productid</th> -->
                                                                <th>Stock Available</th>
                                                                <th>StockValue</th>
                                                            
                                                        </thead>

                                                        <tbody>
                                                           <?php
                                                            $sno= 1;
                                                           $total=0;
                                                           $dis=0;
                                                           $oth=0;
                                                             $query=mysqli_query($con,"SELECT * FROM `products` WHERE `status`=1 AND `qty`>0");
                                                             while($row=mysqli_fetch_assoc($query))
                                                             { 
                                                                $total=$total+$row['qty'];
                                                                $stockvalue=$row['qty']*$row['sprice']*$row['size'];
                                                                $grandstockvalue=$grandstockvalue+$stockvalue;
                                                               
                                                             
                                                             ?>
                                                               <tr id="<?php echo $row['pid'];?>">

                                                                <td><?php echo $sno++?></td>

                                                                
                                                                <td><?php echo $row['pname'];?></td>

                                                                
                                                                <td><?php echo $row['size'];?></td>
                                                                <td><?php echo $row['color'];?></td>


                                                                <td><?php echo $row['rack'];?></td>

                                                            

                                                                <td><?php echo $row['qty'];?></td>
                                                                <td><?php echo $stockvalue;?></td>

                                                            </tr>



                                                           <?php  }

                                                           ?>

                                                        </tbody>
                                                </table>
                                            </td>
                                        </tr>                                    
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    
                    
                    

                 
                       
                    </tbody>
                </table>
                 <div>    
                     <span style="font-weight: bold;margin-left:20px;">Total Value:<?php echo  $grandstockvalue; ?></span>
                    
                </div>
            </div>
        </div>
    </div>
    <script>
        // window.print();
    </script>
</body>
</html>