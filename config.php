<?php
$servername = "localhost";
$username   = "root";
$password   = "iserver_server21";
$database   = "finance_tracker";

$con = mysqli_connect($servername, $username, $password, $database);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($con, "utf8mb4");
date_default_timezone_set("Africa/Accra");

function clean($value)
{
    return htmlspecialchars(trim((string)$value), ENT_QUOTES, 'UTF-8');
}
?>