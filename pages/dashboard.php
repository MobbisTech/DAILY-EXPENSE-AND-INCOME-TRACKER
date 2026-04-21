<?php
include "../config.php";
$pageTitle = "Dashboard";
include "../includes/header.php";
include "../includes/sidebar.php";
?>
<div class="content">

    <div class="stats" id="dashboardCards">
        <div class="stat-box stat-income"><h3>Today Income</h3><h2 id="today_income">0.00</h2></div>
        <div class="stat-box stat-expense"><h3>Today Expense</h3><h2 id="today_expense">0.00</h2></div>
        <div class="stat-box stat-income"><h3>This Month Income</h3><h2 id="month_income">0.00</h2></div>
        <div class="stat-box stat-expense"><h3>This Month Expense</h3><h2 id="month_expense">0.00</h2></div>
        <div class="stat-box stat-balance"><h3>Net Balance</h3><h2 id="net_balance">0.00</h2></div>
        <div class="stat-box stat-neutral"><h3>Total Accounts</h3><h2 id="total_accounts">0</h2></div>
        <div class="stat-box stat-neutral"><h3>Total Categories</h3><h2 id="total_categories">0</h2></div>
        <div class="stat-box stat-neutral"><h3>Total Transactions</h3><h2 id="total_transactions">0</h2></div>
    </div>

    <div class="card">
        <h3 style="margin-bottom:15px;">Dashboard Chart Filter</h3>
        <div class="grid grid-4">
            <div>
                <label>Period</label>
                <select id="chart_period">
                    <option value="daily">Daily</option>
                    <option value="weekly">Weekly</option>
                    <option value="monthly">Monthly</option>
                </select>
            </div>
            <div>
                <label>Account</label>
                <select id="chart_account">
                    <option value="">All Accounts</option>
                    <?php
                    $resAcc = mysqli_query($con, "SELECT id, account_name FROM accounts WHERE status='Active' ORDER BY account_name ASC");
                    while ($acc = mysqli_fetch_assoc($resAcc)) {
                        echo '<option value="'.$acc['id'].'">'.clean($acc['account_name']).'</option>';
                    }
                    ?>
                </select>
            </div>
            <div>
                <label>From Date</label>
                <input type="date" id="chart_from">
            </div>
            <div>
                <label>To Date</label>
                <input type="date" id="chart_to" value="<?= date('Y-m-d'); ?>">
            </div>
        </div>
        <div class="form-actions">
            <button class="btn btn-primary" onclick="loadDashboard()">Load Chart</button>
        </div>
    </div>

    <div class="card">
        <h3 style="margin-bottom:15px;">Income vs Expense Chart</h3>
        <canvas id="dashboardChart"></canvas>
    </div>
</div>

<script>
let dashboardChart;

function loadDashboard() {
    const period = document.getElementById('chart_period').value;
    const account_id = document.getElementById('chart_account').value;
    const from = document.getElementById('chart_from').value;
    const to = document.getElementById('chart_to').value;

    fetch("../ajax/fetch_dashboard.php?period=" + encodeURIComponent(period) + "&account_id=" + encodeURIComponent(account_id) + "&from=" + encodeURIComponent(from) + "&to=" + encodeURIComponent(to))
    .then(res => res.json())
    .then(data => {
        document.getElementById("today_income").innerText = data.cards.today_income;
        document.getElementById("today_expense").innerText = data.cards.today_expense;
        document.getElementById("month_income").innerText = data.cards.month_income;
        document.getElementById("month_expense").innerText = data.cards.month_expense;
        document.getElementById("net_balance").innerText = data.cards.net_balance;
        document.getElementById("total_accounts").innerText = data.cards.total_accounts;
        document.getElementById("total_categories").innerText = data.cards.total_categories;
        document.getElementById("total_transactions").innerText = data.cards.total_transactions;

        if (dashboardChart) dashboardChart.destroy();

        const ctx = document.getElementById("dashboardChart").getContext("2d");
        dashboardChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.chart.labels,
                datasets: [
                    {
                        label: 'Income',
                        data: data.chart.income,
                        backgroundColor: 'rgba(34,197,94,0.7)',
                        borderColor: 'rgba(34,197,94,1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Expense',
                        data: data.chart.expense,
                        backgroundColor: 'rgba(239,68,68,0.7)',
                        borderColor: 'rgba(239,68,68,1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive:true,
                maintainAspectRatio:false,
                scales:{ y:{ beginAtZero:true } }
            }
        });
    });
}
loadDashboard();
</script>

<?php include "../includes/footer.php"; ?>