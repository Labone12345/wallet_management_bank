<?php
session_start();
include "php/config.php";

if (!isset($_SESSION['valid'])) {
    header("Location: login.php");
    exit();
}

$userId   = $_SESSION['id'];
$loanType = $_POST['loan_type'];
$amount   = (float) str_replace(',', '', $_POST['amount']);
$method   = $_POST['method'];

// Upload folder
$uploadDir = "uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// File upload helper
function uploadFile($file, $dir) {
    $filename = time() . "_" . basename($file['name']);
    $path = $dir . $filename;
    move_uploaded_file($file['tmp_name'], $path);
    return $path;
}

$nidFile    = uploadFile($_FILES['nid_file'], $uploadDir);
$incomeFile = uploadFile($_FILES['income_file'], $uploadDir);
$bankFile   = uploadFile($_FILES['bank_file'], $uploadDir);

// Insert loan
$sql = "INSERT INTO loans (UserId, Amount, Status)
        VALUES ('$userId', '$amount', 'pending')";
mysqli_query($con, $sql);

$loanId = mysqli_insert_id($con);

// Insert documents
$sql2 = "INSERT INTO loan_documents
        (loan_id, user_id, nid_file, income_file, bank_file, status)
        VALUES
        ('$loanId', '$userId', '$nidFile', '$incomeFile', '$bankFile', 'submitted')";
mysqli_query($con, $sql2);

// Redirect
header("Location: success.php?amount=".$amount);
exit();
