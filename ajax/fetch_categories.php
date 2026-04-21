<?php
include "../config.php";
header("Content-Type: application/json");

$result = mysqli_query($con, "SELECT * FROM categories ORDER BY id DESC");
$html = "";
$sn = 1;

while ($row = mysqli_fetch_assoc($result)) {
    $html .= '<tr>
        <td>'.$sn++.'</td>
        <td>'.clean($row['category_name']).'</td>
        <td>'.clean($row['category_type']).'</td>
        <td><button class="btn btn-danger" onclick="deleteCategory('.$row['id'].')">Delete</button></td>
    </tr>';
}

if ($html == "") {
    $html = '<tr><td colspan="4">No category found.</td></tr>';
}

echo json_encode(["html"=>$html]);