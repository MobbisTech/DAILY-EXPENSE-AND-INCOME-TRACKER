<?php
include "../config.php";
header("Content-Type: application/json");

$period = trim($_GET['period'] ?? 'daily');
$type = trim($_GET['type'] ?? '');
$account_id = (int)($_GET['account_id'] ?? 0);
$category_id = (int)($_GET['category_id'] ?? 0);
$from = trim($_GET['from'] ?? '');
$to = trim($_GET['to'] ?? '');

$where = " WHERE 1=1 ";
if ($type != '') $where .= " AND transaction_type = '".mysqli_real_escape_string($con, $type)."' ";
if ($account_id > 0) $where .= " AND account_id = $account_id ";
if ($category_id > 0) $where .= " AND category_id = $category_id ";
if ($from != '') $where .= " AND transaction_date >= '".mysqli_real_escape_string($con, $from)."' ";
if ($to != '') $where .= " AND transaction_date <= '".mysqli_real_escape_string($con, $to)."' ";

if ($period == "weekly") {
    $sql = "SELECT YEARWEEK(transaction_date,1) AS grp,
            MIN(transaction_date) AS label_date,
            SUM(CASE WHEN transaction_type='Income' THEN amount ELSE 0 END) AS income,
            SUM(CASE WHEN transaction_type='Expense' THEN amount ELSE 0 END) AS expense
            FROM transactions
            $where
            GROUP BY YEARWEEK(transaction_date,1)
            ORDER BY MIN(transaction_date) ASC";
} elseif ($period == "monthly") {
    $sql = "SELECT DATE_FORMAT(transaction_date,'%Y-%m') AS grp,
            MIN(transaction_date) AS label_date,
            SUM(CASE WHEN transaction_type='Income' THEN amount ELSE 0 END) AS income,
            SUM(CASE WHEN transaction_type='Expense' THEN amount ELSE 0 END) AS expense
            FROM transactions
            $where
            GROUP BY DATE_FORMAT(transaction_date,'%Y-%m')
            ORDER BY MIN(transaction_date) ASC";
} else {
    $sql = "SELECT transaction_date AS grp,
            transaction_date AS label_date,
            SUM(CASE WHEN transaction_type='Income' THEN amount ELSE 0 END) AS income,
            SUM(CASE WHEN transaction_type='Expense' THEN amount ELSE 0 END) AS expense
            FROM transactions
            $where
            GROUP BY transaction_date
            ORDER BY transaction_date ASC";
}

$result = mysqli_query($con, $sql);

$html = "";
$labels = [];
$income = [];
$expense = [];

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        if ($period == "weekly") {
            $label = "Week of ".date("d M Y", strtotime($row['label_date']));
        } elseif ($period == "monthly") {
            $label = date("M Y", strtotime($row['label_date']));
        } else {
            $label = date("d M Y", strtotime($row['label_date']));
        }

        $bal = (float)$row['income'] - (float)$row['expense'];

        $html .= "<tr>
            <td>".clean($label)."</td>
            <td>".number_format($row['income'], 2)."</td>
            <td>".number_format($row['expense'], 2)."</td>
            <td>".number_format($bal, 2)."</td>
        </tr>";

        $labels[] = $label;
        $income[] = (float)$row['income'];
        $expense[] = (float)$row['expense'];
    }
} else {
    $html = '<tr><td colspan="4">No report data found.</td></tr>';
}

echo json_encode([
    "html" => $html,
    "chart" => [
        "labels" => $labels,
        "income" => $income,
        "expense" => $expense
    ]
]);