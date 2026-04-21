<?php
include "../config.php";
header("Content-Type: application/json");

$id = (int)($_POST['id'] ?? 0);
$transaction_type = trim($_POST['transaction_type'] ?? '');
$category_id = (int)($_POST['category_id'] ?? 0);
$account_id = (int)($_POST['account_id'] ?? 0);
$amount = (float)($_POST['amount'] ?? 0);
$description = trim($_POST['description'] ?? '');
$transaction_date = trim($_POST['transaction_date'] ?? '');

if ($id <= 0 || $transaction_type == '' || $category_id <= 0 || $account_id <= 0 || $amount <= 0 || $transaction_date == '') {
    echo json_encode(["status"=>"error","message"=>"Invalid data supplied."]);
    exit;
}

$stmt = mysqli_prepare($con, "UPDATE transactions SET transaction_type=?, category_id=?, account_id=?, amount=?, description=?, transaction_date=? WHERE id=?");
mysqli_stmt_bind_param($stmt, "siidssi", $transaction_type, $category_id, $account_id, $amount, $description, $transaction_date, $id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(["status"=>"success","message"=>"Transaction updated successfully."]);
} else {
    echo json_encode(["status"=>"error","message"=>"Failed to update transaction."]);
}