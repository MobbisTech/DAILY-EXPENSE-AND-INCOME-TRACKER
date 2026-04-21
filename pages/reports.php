<?php
include "../config.php";
$pageTitle = "Reports & Charts";
include "../includes/header.php";
include "../includes/sidebar.php";
?>
<div class="content">

    <div class="card">
        <h3 style="margin-bottom:15px;">Filter Reports and Charts</h3>
        <div class="grid grid-4">
            <div>
                <label>Period</label>
                <select id="report_period">
                    <option value="daily">Daily</option>
                    <option value="weekly">Weekly</option>
                    <option value="monthly">Monthly</option>
                </select>
            </div>
            <div>
                <label>Type</label>
                <select id="report_type">
                    <option value="">All</option>
                    <option value="Income">Income</option>
                    <option value="Expense">Expense</option>
                </select>
            </div>
            <div>
                <label>Account</label>
                <select id="report_account">
                    <option value="">All Accounts</option>
                    <?php
                    $racc = mysqli_query($con, "SELECT id, account_name FROM accounts WHERE status='Active' ORDER BY account_name ASC");
                    while ($a = mysqli_fetch_assoc($racc)) {
                        echo '<option value="'.$a['id'].'">'.clean($a['account_name']).'</option>';
                    }
                    ?>
                </select>
            </div>
            <div>
                <label>Category</label>
                <select id="report_category">
                    <option value="">All Categories</option>
                    <?php
                    $rcat = mysqli_query($con, "SELECT id, category_name FROM categories WHERE status='Active' ORDER BY category_name ASC");
                    while ($c = mysqli_fetch_assoc($rcat)) {
                        echo '<option value="'.$c['id'].'">'.clean($c['category_name']).'</option>';
                    }
                    ?>
                </select>
            </div>
            <div>
                <label>From</label>
                <input type="date" id="report_from">
            </div>
            <div>
                <label>To</label>
                <input type="date" id="report_to" value="<?= date('Y-m-d'); ?>">
            </div>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" onclick="loadReports()">Load Report</button>
        </div>
    </div>

    <div class="card">
        <h3 style="margin-bottom:15px;">Filtered Chart</h3>
        <canvas id="reportChart"></canvas>
    </div>

    <div class="card">
        <h3 style="margin-bottom:15px;">Filtered Report Table</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Period</th>
                        <th>Income</th>
                        <th>Expense</th>
                        <th>Balance</th>
                    </tr>
                </thead>
                <tbody id="reportTableBody"></tbody>
            </table>
        </div>
    </div>
</div>

<script>
let reportChart;

function loadReports() {
    const params = new URLSearchParams({
        period: document.getElementById("report_period").value,
        type: document.getElementById("report_type").value,
        account_id: document.getElementById("report_account").value,
        category_id: document.getElementById("report_category").value,
        from: document.getElementById("report_from").value,
        to: document.getElementById("report_to").value
    });

    fetch("../ajax/fetch_reports.php?" + params.toString())
    .then(res => res.json())
    .then(data => {
        document.getElementById("reportTableBody").innerHTML = data.html;

        if (reportChart) reportChart.destroy();

        const ctx = document.getElementById("reportChart").getContext("2d");
        reportChart = new Chart(ctx, {
            type:'line',
            data:{
                labels:data.chart.labels,
                datasets:[
                    {
                        label:'Income',
                        data:data.chart.income,
                        backgroundColor:'rgba(34,197,94,0.2)',
                        borderColor:'rgba(34,197,94,1)',
                        borderWidth:2,
                        tension:0.3
                    },
                    {
                        label:'Expense',
                        data:data.chart.expense,
                        backgroundColor:'rgba(239,68,68,0.2)',
                        borderColor:'rgba(239,68,68,1)',
                        borderWidth:2,
                        tension:0.3
                    }
                ]
            },
            options:{
                responsive:true,
                maintainAspectRatio:false,
                scales:{ y:{ beginAtZero:true } }
            }
        });
    });
}
loadReports();
</script>
<?php include "../includes/footer.php"; ?>