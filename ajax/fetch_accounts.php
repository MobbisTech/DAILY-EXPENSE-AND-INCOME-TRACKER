<?php
include "../config.php";
header("Content-Type: application/json");

$result = mysqli_query($con, "SELECT * FROM accounts ORDER BY id DESC");
$html = "";
$sn = 1;

while ($row = mysqli_fetch_assoc($result)) {
    $html .= '<tr>
        <td>'.$sn++.'</td>
        <td>'.clean($row['account_name']).'</td>
        <td>'.clean($row['account_type']).'</td>
        <td>'.number_format($row['opening_balance'],2).'</td>
        <td><button class="btn btn-danger" onclick="deleteAccount('.$row['id'].')">Delete</button></td>
    </tr>';
}

if ($html == "") {
    $html = '<tr><td colspan="5">No account found.</td></tr>';
}

echo json_encode(["html"=>$html]);