<?php
session_start();
require_once('config/connection.php');

if(!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit;
}

// Check actual table structure first for customer_payments
$check_columns = mysqli_query($con, "SHOW COLUMNS FROM customer_payments");
$has_customer_id = false;
$has_name = false;
$has_date_column = false;
$date_column_name = 'date';

if($check_columns) {
    while($column = mysqli_fetch_assoc($check_columns)) {
        if($column['Field'] == 'customer_id') $has_customer_id = true;
        if($column['Field'] == 'name') $has_name = true;
        if($column['Field'] == 'payment_date' || $column['Field'] == 'date' || $column['Field'] == 'created_at') {
            $has_date_column = true;
            $date_column_name = $column['Field'];
        }
    }
}

// ✅ FILTER VARIABLES
$date1 = isset($_GET['date1']) ? mysqli_real_escape_string($con, $_GET['date1']) : '';
$date2 = isset($_GET['date2']) ? mysqli_real_escape_string($con, $_GET['date2']) : '';
$is_filtered = !empty($date1) && !empty($date2);

$where_condition = "WHERE status=1";

// ✅ Handle Filter (Date Range)
if($is_filtered) {
    // Check if customer_payments has date column
    if($has_date_column) {
        // Get customers that have payments in the date range
        $customer_ids_sql = "SELECT DISTINCT cid FROM customer_payments WHERE $date_column_name BETWEEN '$date1' AND '$date2' AND status=1";
        $customer_ids_result = mysqli_query($con, $customer_ids_sql);
        
        $customer_ids = [];
        if($customer_ids_result && mysqli_num_rows($customer_ids_result) > 0) {
            while($row = mysqli_fetch_assoc($customer_ids_result)) {
                $customer_ids[] = $row['customer_id'];
            }
        }
        
        if(!empty($customer_ids)) {
            $customer_ids_str = implode(',', $customer_ids);
            $where_condition .= " AND customer_id IN ($customer_ids_str)";
        } else {
            $where_condition .= " AND 1=0"; // No results if no customers found
        }
    } else {
        // If no date column in customer_payments, filter by customer_payments_details date
        $where_condition .= " AND created_date BETWEEN '$date1' AND '$date2'";
    }
}

// ✅ Fetch all records for print (no pagination)
$sql = "SELECT * FROM `customer_payments_details` $where_condition ORDER BY id DESC";
$run = mysqli_query($con, $sql);

// Calculate total balance
$totaloldbalance = 0;
$all_records = [];
if($run && mysqli_num_rows($run) > 0) {
    while($row = mysqli_fetch_assoc($run)) {
        $totaloldbalance += $row['total_balance'] ?? 0;
        $all_records[] = $row;
    }
}

// Get current balance for non-filtered view - FIXED THE COLUMN NAME
// First, let's check what balance column exists in customers table
$check_customer_columns = mysqli_query($con, "SHOW COLUMNS FROM customers");
$balance_column = 'total_balance'; // default column name

if($check_customer_columns) {
    while($column = mysqli_fetch_assoc($check_customer_columns)) {
        // Check for common balance column names
        if(in_array($column['Field'], ['advance', 'balance', 'total_balance', 'current_balance', 'remaining_balance'])) {
            $balance_column = $column['Field'];
            break;
        }
    }
}

// Use the correct column name for balance calculation
$query_cust = mysqli_query($con, "SELECT SUM($balance_column) AS current_balance FROM customers WHERE status=1");
$fetch_blc = $query_cust ? mysqli_fetch_assoc($query_cust) : null;
$current_balance = $fetch_blc['current_balance'] ?? 0;

$others = $_SESSION['others'] ?? '';

if(isset($_SESSION['cart'])) {
    $cart = $_SESSION['cart'];
    unset($_SESSION['cart']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Ledger Report</title>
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
        border-bottom: 2px solid #333;
        text-align: left;
    }
    th {
        margin: 10px;
        padding: 5px;
    }

    .filter-info {
        background: #f8f9fa;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 20px;
        border-left: 4px solid #1ab394;
    }

    .total-balance {
        font-weight: bold;
        margin-top: 20px;
        padding: 15px;
        background: #e9ecef;
        border-radius: 5px;
        text-align: center;
        font-size: 16px;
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
</head>
<body>
    <div class="body-wrap">
        <div class="container" width="600">
            <div class="content">
                <table width="100%" cellpadding="0" cellspacing="0">
                    <tbody>
                        <tr>
                            <td class="content-block" colspan="3">
                                <h2 style="text-align:center; font-weight: 700;">Abid & Company</h2>
                                <p style="text-align:center;">Generated on: <?php echo date('Y-m-d H:i:s'); ?></p>
                            </td>
                        </tr>
                        
                        <?php if($is_filtered): ?>
                        <tr>
                            <td colspan="3" class="content-block">
                                <div class="filter-info">
                                    <strong>Filter Applied:</strong> Date Range from <?php echo htmlspecialchars($date1); ?> to <?php echo htmlspecialchars($date2); ?>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>

                        <tr>
                            <td colspan="3" class="content-block">
                                <table class="invoice">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <h3>Customer Ledger Report</h3>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <table class="invoice-items" cellpadding="0" cellspacing="0">
                                                    <thead>
                                                        <tr>
                                                            <th>Sr no</th>
                                                            <th>Customer Name</th>
                                                            <th>Total Balance</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $sno = 1;
                                                        $total = 0;
                                                        if(!empty($all_records)) {
                                                            foreach($all_records as $row) {
                                                                $total += $row['total_balance'];
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $sno++; ?></td>
                                                            <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                                                            <td>₹<?php echo number_format($row['total_balance'], 2); ?></td>
                                                        </tr>
                                                        <?php 
                                                            }
                                                        } else {
                                                        ?>
                                                        <tr>
                                                            <td colspan="3" style="text-align: center; padding: 20px;">
                                                                No records found
                                                            </td>
                                                        </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>                                    
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        
                        <tr>
                            <td colspan="3" class="content-block">
                                <div class="total-balance">
                                    <?php if($is_filtered): ?>
                                        Filtered Total Balance: ₹<?php echo number_format($totaloldbalance, 2); ?>
                                    <?php else: ?>
                                        Total Current Balance: ₹<?php echo number_format($current_balance, 2); ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <script>
        // Auto-print when page loads
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        }
    </script>
</body>
</html>