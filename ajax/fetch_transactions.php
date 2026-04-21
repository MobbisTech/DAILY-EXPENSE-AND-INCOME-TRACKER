<?php
include "../config.php";
header("Content-Type: application/json");

$type = trim($_GET['type'] ?? '');
$account_id = (int)($_GET['account_id'] ?? 0);
$from = trim($_GET['from'] ?? '');
$to = trim($_GET['to'] ?? '');
$search = trim($_GET['search'] ?? '');

$where = " WHERE 1=1 ";
$params = [];
$types = "";

if ($type != '') {
    $where .= " AND t.transaction_type=? ";
    $params[] = $type;
    $types .= "s";
}
if ($account_id > 0) {
    $where .= " AND t.account_id=? ";
    $params[] = $account_id;
    $types .= "i";
}
if ($from != '') {
    $where .= " AND t.transaction_date>=? ";
    $params[] = $from;
    $types .= "s";
}
if ($to != '') {
    $where .= " AND t.transaction_date<=? ";
    $params[] = $to;
    $types .= "s";
}
if ($search != '') {
    $where .= " AND (t.description LIKE ? OR c.category_name LIKE ? OR a.account_name LIKE ?) ";
    $like = "%".$search."%";
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $types .= "sss";
}

$sql = "SELECT t.*, c.category_name, a.account_name
        FROM transactions t
        INNER JOIN categories c ON t.category_id = c.id
        INNER JOIN accounts a ON t.account_id = a.id
        $where
        ORDER BY t.transaction_date DESC, t.id DESC";

$stmt = mysqli_prepare($con, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$html = "";
$sn = 1;

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $typeBadge = $row['transaction_type'] == "Income"
            ? '<span class="badge-income">Income</span>'
            : '<span class="badge-expense">Expense</span>';

        $html .= '<tr>
            <td>'.$sn++.'</td>
            <td>'.clean($row['transaction_date']).'</td>
            <td>'.$typeBadge.'</td>
            <td>'.clean($row['category_name']).'</td>
            <td>'.clean($row['account_name']).'</td>
            <td>'.clean($row['description']).'</td>
            <td>'.number_format($row['amount'],2).'</td>
            <td>
                <div class="action-group">
                    <button class="btn btn-warning" onclick="editTransaction('.$row['id'].')">Edit</button>
                    <button class="btn btn-danger" onclick="deleteTransaction('.$row['id'].')">Delete</button>
                </div>
            </td>
        </tr>';
    }
} else {
    $html = '<tr><td colspan="8">No transactions found.</td></tr>';
}

echo json_encode(["html"=>$html]);