<?php
include "../config.php";
header("Content-Type: application/json");

$account_name = trim($_POST['account_name'] ?? '');
$account_type = trim($_POST['account_type'] ?? '');
$opening_balance = (float)($_POST['opening_balance'] ?? 0);

if ($account_name == '' || $account_type == '') {
    echo json_encode(["status"=>"error","message"=>"Please fill all fields."]);
    exit;
}

$stmt = mysqli_prepare($con, "INSERT INTO accounts (account_name, account_type, opening_balance) VALUES (?,?,?)");
mysqli_stmt_bind_param($stmt, "ssd", $account_name, $account_type, $opening_balance);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(["status"=>"success","message"=>"Account added successfully."]);
} else {
    echo json_encode(["status"=>"error","message"=>"Failed to add account."]);
}