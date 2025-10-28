<?php
session_start();
require_once('config/connection.php');

if(!isset($_SESSION['id'])) {
    header('Location:index.php');
    exit;
}

$invoice_no = $_GET['invoice_no'];
$ds_query = mysqli_query($con, "SELECT others, received, remaining FROM `sale_details` WHERE `status`=1 AND invoice='$invoice_no'");
$row_dis = mysqli_fetch_assoc($ds_query);

$sql_single = mysqli_query($con, "SELECT `date`, `others`, `cus_name`, `cashparty`, `invoice`, `com_name` FROM `sales` WHERE `invoice`='$invoice_no' AND `status`=1");
$fetch = mysqli_fetch_assoc($sql_single);

$sql = mysqli_query($con, "SELECT * FROM `sales` WHERE `invoice`='$invoice_no' AND `status`=1");

// Feet total calculate karne ke liye
$feet_total = 0;
$total = 0;

// Pehle data store karo array mein taaki baar baar fetch na karna pade
$records = [];
while($list = mysqli_fetch_assoc($sql)) {
    $records[] = $list;
    $total += $list['amount'];
    $feet_total += $list['feets']; // Feet total calculate karo
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bill - Invoice #<?php echo $invoice_no; ?></title>
</head>
<style>
    /* Your existing CSS remains the same */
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

    table td {
        vertical-align: top;
    }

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
        clear: both !important;
    }

    .content {
        max-width: 600px;
        margin: 0 auto;
        display: block;
        padding: 20px;
    }

    .main {
        background: #fff;
        border: 1px solid #e9e9e9;
        border-radius: 3px;
    }

    .content-wrap {
        padding: 20px;
    }

    .content-block {
        padding: 0 0 20px;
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

    .invoice {
        margin: 40px auto;
        text-align: left;
        width: 100%;
    }
    .invoice td {
        padding: 5px 0;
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

    /* New styles for amount alignment */
    .amount-column {
        text-align: right;
    }
    
    .total-section {
        margin-top: 20px;
        text-align: right;
    }
    
    .total-row {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 5px;
    }
    
    .total-label {
        width: 120px;
        font-weight: bold;
        text-align: right;
        padding-right: 10px;
    }
    
    .total-value {
        width: 80px;
        text-align: right;
        font-weight: bold;
    }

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
                                            <td>
                                                <?php echo $fetch['cus_name'];?><br>
                                                <?php echo $fetch['cashparty'];?><br>
                                                Invoice #<?php echo $fetch['invoice']; ?><br>
                                                Date: <?php echo $fetch['date']; ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <table class="invoice-items" cellpadding="0" cellspacing="0">
                                                    <thead>
                                                        <tr>
                                                            <th>ItemName</th>
                                                            <th>Company</th>
                                                            <th>Color</th>
                                                            <th>Size</th>
                                                            <th>Qty</th>
                                                            <th>Feet</th>
                                                            <th>Rate</th>
                                                            <th>Discount</th>
                                                            <th>Value</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach($records as $list): ?>
                                                        <tr>
                                                            <td><?php echo $list['pname'];?></td>
                                                            <td><?php echo $fetch['com_name'];?></td>
                                                            <td><?php echo $list['color'];?></td>
                                                            <td><?php echo $list['size'];?></td>
                                                            <td><?php echo $list['qty'];?></td>
                                                            <td class="amount-column"><?php echo $list['feets'];?></td>
                                                            <td class="amount-column"><?php echo $list['rate'];?></td>
                                                            <td class="amount-column"><?php echo round($list['discount']);?></td>
                                                            <td class="amount-column"><?php echo round($list['amount']);?></td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>                                    
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        
                        <!-- Totals Section - Feet total added here -->
                        <tr>
                            <td class="total-section">
                                <div class="total-row">
                                    <span class="total-label">Total Feet:</span>
                                    <span class="total-value"><?php echo round($feet_total, 2); ?></span>
                                </div>
                                <div class="total-row">
                                    <span class="total-label">Total Amount:</span>
                                    <span class="total-value"><?php echo round($total); ?></span>
                                </div>
                                <div class="total-row">
                                    <span class="total-label">Others:</span>
                                    <span class="total-value"><?php echo round($row_dis['others']); ?></span>
                                </div>
                                    <span class="total-label">Grand Total:</span>
                                    <span class="total-value"><?php echo round($total + $row_dis['others']); ?></span>
                                </div>
                                <div class="total-row">
                                    <span class="total-label">Received:</span>
                                    <span class="total-value"><?php echo round($row_dis['received']); ?></span>
                                </div>
                                <div class="total-row">
                                    <span class="total-label">Remaining:</span>
                                    <span class="total-value"><?php echo round($row_dis['remaining']); ?></span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        window.print();
    </script>
</body>
</html>