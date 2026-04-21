<?php
include "../config.php";
header("Content-Type: application/json");

$transaction_type = trim($_POST['transaction_type'] ?? '');
$category_id = (int)($_POST['category_id'] ?? 0);
$account_id = (int)($_POST['account_id'] ?? 0);
$amount = (float)($_POST['amount'] ?? 0);
$description = trim($_POST['description'] ?? '');
$transaction_date = trim($_POST['transaction_date'] ?? '');

if ($transaction_type == '' || $category_id <= 0 || $account_id <= 0 || $amount <= 0 || $transaction_date == '') {
    echo json_encode(["status"=>"error","message"=>"Please fill all required fields correctly."]);
    exit;
}

$stmt = mysqli_prepare($con, "INSERT INTO transactions (transaction_type, category_id, account_id, amount, description, transaction_date) VALUES (?,?,?,?,?,?)");
mysqli_stmt_bind_param($stmt, "siidss", $transaction_type, $category_id, $account_id, $amount, $description, $transaction_date);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(["status"=>"success","message"=>"Transaction saved successfully."]);
} else {
    echo json_encode(["status"=>"error","message"=>"Failed to save transaction."]);
}