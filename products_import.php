<?php
session_start();
require_once('config/connection.php');

if(!isset($_SESSION['id'])) {
    header('Location:index.php');
    exit();
}

if(isset($_POST['updateimport'])) {
    
    // Check if file was uploaded without errors
    if(!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        die("File upload failed. Error code: " . $_FILES['file']['error']);
    }
    
    $file = $_FILES['file']['tmp_name'];
    
    // Validate file exists and is not empty
    if(empty($file) || !file_exists($file)) {
        die("Invalid file or file path is empty.");
    }
    
    // Check file size
    if($_FILES['file']['size'] == 0) {
        die("Uploaded file is empty.");
    }
    
    // Open file with error handling
    $file_open = fopen($file, "r");
    if($file_open === false) {
        die("Cannot open uploaded file.");
    }
    
    $date = date('Y-m-d H:i:s'); // You were using $date but never defined it
    $successCount = 0;
    $errorCount = 0;
    
    // Process CSV data
    while(($csv = fgetcsv($file_open, 1000, ",")) !== false) {
        // Skip empty rows
        if(empty($csv) || count($csv) < 5) {
            continue;
        }
        
        // Validate and sanitize data
        $pname = mysqli_real_escape_string($con, trim($csv[0]));
        $pcolor = mysqli_real_escape_string($con, trim($csv[1]));
        $psize = mysqli_real_escape_string($con, trim($csv[2]));
        $pprice = floatval($csv[3]); // Convert to float for prices
        $price = floatval($csv[4]);
        
        // Basic validation
        if(empty($pname) || empty($pprice) || empty($price)) {
            $errorCount++;
            continue;
        }
        
        $ins = "INSERT INTO `products`(`pname`, `color`, `size`, `pprice`, `sprice`, `date`, `feet`)
                VALUES ('$pname','$pcolor','$psize','$pprice','$price','$date','$psize')";
        
        if(mysqli_query($con, $ins)) {
            $successCount++;
        } else {
            $errorCount++;
            // Log error for debugging
            error_log("SQL Error: " . mysqli_error($con));
        }
    }
    
    fclose($file_open);
    
    // Show results
    if($successCount > 0) {
        echo "<script>alert('Successfully imported {$successCount} products. Failed: {$errorCount}')</script>";
    } else {
        echo "<script>alert('No products were imported. Please check your CSV file.')</script>";
    }
    
    echo "<script>window.location.href='addNewProduct.php'</script>";
    exit();
}
?>