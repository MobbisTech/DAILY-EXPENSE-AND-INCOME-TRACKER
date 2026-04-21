<?php
include "../config.php";
header("Content-Type: application/json");

$category_name = trim($_POST['category_name'] ?? '');
$category_type = trim($_POST['category_type'] ?? '');

if ($category_name == '' || $category_type == '') {
    echo json_encode(["status"=>"error","message"=>"Please fill all fields."]);
    exit;
}

$stmt = mysqli_prepare($con, "INSERT INTO categories (category_name, category_type) VALUES (?,?)");
mysqli_stmt_bind_param($stmt, "ss", $category_name, $category_type);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(["status"=>"success","message"=>"Category added successfully."]);
} else {
    echo json_encode(["status"=>"error","message"=>"Category already exists or failed to save."]);
}