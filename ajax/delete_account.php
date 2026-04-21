<?php
include "../config.php";
header("Content-Type: application/json");

$id = (int)($_POST['id'] ?? 0);

$check = mysqli_query($con, "SELECT id FROM transactions WHERE account_id='$id' LIMIT 1");
if (mysqli_num_rows($check) > 0) {
    echo json_encode(["status"=>"error","message"=>"This account is already used in transactions and cannot be deleted."]);
    exit;
}

$stmt = mysqli_prepare($con, "DELETE FROM accounts WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(["status"=>"success","message"=>"Account deleted successfully."]);
} else {
    echo json_encode(["status"=>"error","message"=>"Failed to delete account."]);
}