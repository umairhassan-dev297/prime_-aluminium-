<?php
session_start();
require_once('config/connection.php');

if(!isset($_SESSION['id'])) {
    header('Location:index.php');
    exit;
}

$customer_id = $_GET['id'] ?? 0;

// ✅ DATE FILTER VARIABLES
$date1 = isset($_GET['date1']) ? mysqli_real_escape_string($con, $_GET['date1']) : '';
$date2 = isset($_GET['date2']) ? mysqli_real_escape_string($con, $_GET['date2']) : '';
$is_filtered = !empty($date1) && !empty($date2);

// ✅ BUILD WHERE CONDITION WITH DATE FILTER
$where_condition = "WHERE `status`=1 AND cid='$customer_id'";

if($is_filtered) {
    $where_condition .= " AND date BETWEEN '$date1' AND '$date2'";
}

$sql = "SELECT * FROM `customer_payments` $where_condition ORDER BY date DESC";
$run = mysqli_query($con, $sql);

$fetch_cus = mysqli_query($con, "SELECT balance FROM customers WHERE cid='$customer_id'");
$cname = mysqli_query($con, "SELECT DISTINCT `name` FROM customer_payments WHERE cid='$customer_id'");
$fetch_name = mysqli_fetch_assoc($cname);

// Check if main query has results
$hasRecords = ($run && mysqli_num_rows($run) > 0);

// Calculate totals for filtered data
$total_debit = 0;
$total_credit = 0;
$final_balance = 0;

if($hasRecords) {
    // Reset pointer to beginning
    mysqli_data_seek($run, 0);
    
    while($row = mysqli_fetch_assoc($run)) {
        $total_debit += floatval($row['oldbalance'] ?? 0);
        $total_credit += floatval($row['payments'] ?? 0);
        $final_balance = floatval($row['newbalance'] ?? 0);
    }
    
    // Reset pointer again for display
    mysqli_data_seek($run, 0);
}

// Get customer current balance
$t = mysqli_fetch_assoc($fetch_cus);
$customer_balance = $t['balance'] ?? 0;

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

    .filter-info {
        background: #f8f9fa;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 20px;
        border-left: 4px solid #1ab394;
    }

    .total-section {
        margin-top: 20px;
        padding: 15px;
        background: #e9ecef;
        border-radius: 5px;
        text-align: center;
        font-weight: bold;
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
                                <h2 style="text-align:center; font-weight: 700;">Customer Ledger Report</h2>
                                <p style="text-align:center;">Generated on: <?php echo date('Y-m-d H:i:s'); ?></p>
                            </td>
                        </tr>

                        <!-- DATE FILTER FORM -->
                        <tr>
                            <td colspan="3" class="content-block">
                                <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                                    <form method="GET" action="" style="display: flex; gap: 10px; align-items: end; flex-wrap: wrap;">
                                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($customer_id); ?>">
                                        <div>
                                            <label style="display: block; margin-bottom: 5px; font-weight: bold;">Date From</label>
                                            <input type="date" name="date1" value="<?php echo htmlspecialchars($date1); ?>" 
                                                   style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                                        </div>
                                        <div>
                                            <label style="display: block; margin-bottom: 5px; font-weight: bold;">Date To</label>
                                            <input type="date" name="date2" value="<?php echo htmlspecialchars($date2); ?>" 
                                                   style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                                        </div>
                                        <div>
                                            <button type="submit" 
                                                    style="padding: 8px 20px; background: #1ab394; color: white; border: none; border-radius: 4px; cursor: pointer;">
                                                Filter
                                            </button>
                                            <?php if($is_filtered): ?>
                                            <a href="?id=<?php echo $customer_id; ?>" 
                                               style="padding: 8px 20px; background: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block;">
                                                Clear
                                            </a>
                                            <?php endif; ?>
                                        </div>
                                    </form>
                                </div>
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
                                <div style="margin-bottom: 20px;">
                                    <span style="font-weight: bold; font-size: 16px;">Customer Name: <?php echo htmlspecialchars($fetch_name['name'] ?? 'N/A'); ?></span>
                                </div>
                                <table class="invoice">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <?php if($hasRecords): ?>
                                                <table class="invoice-items" cellpadding="0" cellspacing="0" style="width: 100%; table-layout: fixed;">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 35%; padding: 8px 12px; text-align: left; border-bottom: 2px solid #333;">Description</th>
                                                            <th style="width: 15%; padding: 8px 12px; text-align: right; border-bottom: 2px solid #333;">Debit</th>
                                                            <th style="width: 15%; padding: 8px 12px; text-align: right; border-bottom: 2px solid #333;">Credit</th>
                                                            <th style="width: 15%; padding: 8px 12px; text-align: right; border-bottom: 2px solid #333;">NewBalance</th>
                                                            <th style="width: 20%; padding: 8px 12px; text-align: center; border-bottom: 2px solid #333;">Date</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php while($row = mysqli_fetch_assoc($run)): ?>
                                                            <tr style="border-bottom: 1px solid #eee;">
                                                                <td style="width: 35%; padding: 8px 12px; text-align: left; word-wrap: break-word; vertical-align: top;">
                                                                    <?php echo htmlspecialchars($row['description'] ?? ''); ?>
                                                                </td>
                                                                <td style="width: 15%; padding: 8px 12px; text-align: right; vertical-align: top;">
                                                                    <?php echo number_format(floatval($row['oldbalance'] ?? 0), 2); ?>
                                                                </td>
                                                                <td style="width: 15%; padding: 8px 12px; text-align: right; vertical-align: top;">
                                                                    <?php echo number_format(floatval($row['payments'] ?? 0), 2); ?>
                                                                </td>
                                                                <td style="width: 15%; padding: 8px 12px; text-align: right; vertical-align: top;">
                                                                    <?php echo number_format(floatval($row['newbalance'] ?? 0), 2); ?>
                                                                </td>
                                                                <td style="width: 20%; padding: 8px 12px; text-align: center; vertical-align: top;">
                                                                    <?php echo htmlspecialchars($row['date'] ?? ''); ?>
                                                                </td>
                                                            </tr>
                                                        <?php endwhile; ?>
                                                    </tbody>
                                                </table>

                                                <!-- TOTAL SECTION -->
                                                <div class="total-section">
                                                    <?php if($is_filtered): ?>
                                                        Filtered Totals: 
                                                        Debit: <?php echo number_format($total_debit, 2); ?> | 
                                                        Credit: <?php echo number_format($total_credit, 2); ?> | 
                                                        Final Balance: <?php echo number_format($final_balance, 2); ?>
                                                    <?php else: ?>
                                                        Grand Totals: 
                                                        Debit: <?php echo number_format($total_debit, 2); ?> | 
                                                        Credit: <?php echo number_format($total_credit, 2); ?> | 
                                                        Final Balance: <?php echo number_format($final_balance, 2); ?>
                                                    <?php endif; ?>
                                                </div>

                                                <?php else: ?>
                                                    <div style="text-align: center; padding: 40px; color: #666;">
                                                        <p>
                                                            <?php if($is_filtered): ?>
                                                                No records found for the selected date range.
                                                            <?php else: ?>
                                                                No records found for this customer.
                                                            <?php endif; ?>
                                                        </p>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                        </tr>                                    
                                    </tbody>
                                </table>
                            </td>
                        </tr>

                        <!-- CUSTOMER CURRENT BALANCE -->
                        <tr>
                            <td colspan="3" class="content-block">
                                <div style="text-align:center; margin-top: 20px;">
                                    <span style="font-weight: bold; font-size: 16px;">
                                        Current Balance: <?php echo number_format(floatval($customer_balance), 2); ?>
                                    </span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        <?php if($hasRecords): ?>
        // Auto-print when page loads (only if records found)
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        }
        <?php endif; ?>
    </script>
</body>
</html>