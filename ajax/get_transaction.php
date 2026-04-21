<?php
include "../config.php";
header("Content-Type: application/json");

$id = (int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare($con, "SELECT * FROM transactions WHERE id=? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    echo json_encode(["status"=>"success","data"=>$row]);
} else {
    echo json_encode(["status"=>"error","message"=>"Record not found."]);
}