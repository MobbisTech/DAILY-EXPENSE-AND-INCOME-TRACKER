<?php
include "../config.php";
header("Content-Type: application/json");

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(["status"=>"error","message"=>"Invalid transaction ID."]);
    exit;
}

$stmt = mysqli_prepare($con, "DELETE FROM transactions WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(["status"=>"success","message"=>"Transaction deleted successfully."]);
} else {
    echo json_encode(["status"=>"error","message"=>"Failed to delete transaction."]);
}