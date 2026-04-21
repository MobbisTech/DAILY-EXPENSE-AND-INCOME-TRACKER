<?php
include "../config.php";
header("Content-Type: application/json");

$period = trim($_GET['period'] ?? 'daily');
$account_id = (int)($_GET['account_id'] ?? 0);
$from = trim($_GET['from'] ?? '');
$to = trim($_GET['to'] ?? '');

function getTotal($con, $sql) {
    $res = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($res);
    return number_format((float)($row['total'] ?? 0), 2);
}

$today_income = getTotal($con, "SELECT SUM(amount) AS total FROM transactions WHERE transaction_type='Income' AND transaction_date=CURDATE()");
$today_expense = getTotal($con, "SELECT SUM(amount) AS total FROM transactions WHERE transaction_type='Expense' AND transaction_date=CURDATE()");
$month_income = getTotal($con, "SELECT SUM(amount) AS total FROM transactions WHERE transaction_type='Income' AND YEAR(transaction_date)=YEAR(CURDATE()) AND MONTH(transaction_date)=MONTH(CURDATE())");
$month_expense = getTotal($con, "SELECT SUM(amount) AS total FROM transactions WHERE transaction_type='Expense' AND YEAR(transaction_date)=YEAR(CURDATE()) AND MONTH(transaction_date)=MONTH(CURDATE())");

$incomeAll = (float)str_replace(',', '', getTotal($con, "SELECT SUM(amount) AS total FROM transactions WHERE transaction_type='Income'"));
$expenseAll = (float)str_replace(',', '', getTotal($con, "SELECT SUM(amount) AS total FROM transactions WHERE transaction_type='Expense'"));
$net_balance = number_format($incomeAll - $expenseAll, 2);

$total_accounts = mysqli_num_rows(mysqli_query($con, "SELECT id FROM accounts"));
$total_categories = mysqli_num_rows(mysqli_query($con, "SELECT id FROM categories"));
$total_transactions = mysqli_num_rows(mysqli_query($con, "SELECT id FROM transactions"));

$where = " WHERE 1=1 ";
if ($account_id > 0) $where .= " AND account_id = $account_id ";
if ($from != '') $where .= " AND transaction_date >= '".mysqli_real_escape_string($con, $from)."' ";
if ($to != '') $where .= " AND transaction_date <= '".mysqli_real_escape_string($con, $to)."' ";

$labels = [];
$income = [];
$expense = [];

if ($period == "weekly") {
    $sql = "SELECT YEARWEEK(transaction_date,1) AS grp,
            MIN(transaction_date) AS label_date,
            SUM(CASE WHEN transaction_type='Income' THEN amount ELSE 0 END) AS income,
            SUM(CASE WHEN transaction_type='Expense' THEN amount ELSE 0 END) AS expense
            FROM transactions $where
            GROUP BY YEARWEEK(transaction_date,1)
            ORDER BY MIN(transaction_date) ASC
            LIMIT 12";
} elseif ($period == "monthly") {
    $sql = "SELECT DATE_FORMAT(transaction_date,'%Y-%m') AS grp,
            MIN(transaction_date) AS label_date,
            SUM(CASE WHEN transaction_type='Income' THEN amount ELSE 0 END) AS income,
            SUM(CASE WHEN transaction_type='Expense' THEN amount ELSE 0 END) AS expense
            FROM transactions $where
            GROUP BY DATE_FORMAT(transaction_date,'%Y-%m')
            ORDER BY MIN(transaction_date) ASC
            LIMIT 12";
} else {
    $sql = "SELECT transaction_date AS grp,
            transaction_date AS label_date,
            SUM(CASE WHEN transaction_type='Income' THEN amount ELSE 0 END) AS income,
            SUM(CASE WHEN transaction_type='Expense' THEN amount ELSE 0 END) AS expense
            FROM transactions $where
            GROUP BY transaction_date
            ORDER BY transaction_date ASC
            LIMIT 15";
}

$res = mysqli_query($con, $sql);
while ($row = mysqli_fetch_assoc($res)) {
    if ($period == "weekly") {
        $labels[] = "Week of ".date("d M Y", strtotime($row['label_date']));
    } elseif ($period == "monthly") {
        $labels[] = date("M Y", strtotime($row['label_date']));
    } else {
        $labels[] = date("d M Y", strtotime($row['label_date']));
    }

    $income[] = (float)$row['income'];
    $expense[] = (float)$row['expense'];
}

echo json_encode([
    "cards" => [
        "today_income" => $today_income,
        "today_expense" => $today_expense,
        "month_income" => $month_income,
        "month_expense" => $month_expense,
        "net_balance" => $net_balance,
        "total_accounts" => $total_accounts,
        "total_categories" => $total_categories,
        "total_transactions" => $total_transactions
    ],
    "chart" => [
        "labels" => $labels,
        "income" => $income,
        "expense" => $expense
    ]
]);