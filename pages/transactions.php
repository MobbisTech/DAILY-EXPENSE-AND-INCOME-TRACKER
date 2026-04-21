<?php
include "../config.php";
$pageTitle = "Transactions";
include "../includes/header.php";
include "../includes/sidebar.php";
?>
<div class="content">

    <div class="card">
        <h3 style="margin-bottom:15px;">Add / Edit Transaction</h3>
        <form id="transactionForm">
            <input type="hidden" id="id" name="id">

            <div class="grid grid-4">
                <div>
                    <label>Transaction Type</label>
                    <select name="transaction_type" id="transaction_type" required>
                        <option value="">Select Type</option>
                        <option value="Income">Income</option>
                        <option value="Expense">Expense</option>
                    </select>
                </div>
                <div>
                    <label>Category</label>
                    <select name="category_id" id="category_id" required>
                        <option value="">Select Category</option>
                        <?php
                        $cats = mysqli_query($con, "SELECT * FROM categories WHERE status='Active' ORDER BY category_name ASC");
                        while ($cat = mysqli_fetch_assoc($cats)) {
                            echo '<option value="'.$cat['id'].'">'.clean($cat['category_name']).'</option>';
                        }
                        ?>
                    </select>
                </div>
                <div>
                    <label>Account</label>
                    <select name="account_id" id="account_id" required>
                        <option value="">Select Account</option>
                        <?php
                        $accs = mysqli_query($con, "SELECT * FROM accounts WHERE status='Active' ORDER BY account_name ASC");
                        while ($acc = mysqli_fetch_assoc($accs)) {
                            echo '<option value="'.$acc['id'].'">'.clean($acc['account_name']).'</option>';
                        }
                        ?>
                    </select>
                </div>
                <div>
                    <label>Amount</label>
                    <input type="number" step="0.01" min="0.01" name="amount" id="amount" required>
                </div>
                <div>
                    <label>Date</label>
                    <input type="date" name="transaction_date" id="transaction_date" value="<?= date('Y-m-d'); ?>" required>
                </div>
                <div style="grid-column: span 3;">
                    <label>Description</label>
                    <textarea name="description" id="description" rows="2"></textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary" id="saveBtn">Save Transaction</button>
                <button type="button" class="btn btn-secondary" onclick="resetForm()">Reset</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h3 style="margin-bottom:15px;">Filter Transactions</h3>
        <div class="grid grid-4">
            <div>
                <label>Type</label>
                <select id="filter_type">
                    <option value="">All</option>
                    <option value="Income">Income</option>
                    <option value="Expense">Expense</option>
                </select>
            </div>
            <div>
                <label>Account</label>
                <select id="filter_account">
                    <option value="">All Accounts</option>
                    <?php
                    $accs2 = mysqli_query($con, "SELECT * FROM accounts WHERE status='Active' ORDER BY account_name ASC");
                    while ($acc2 = mysqli_fetch_assoc($accs2)) {
                        echo '<option value="'.$acc2['id'].'">'.clean($acc2['account_name']).'</option>';
                    }
                    ?>
                </select>
            </div>
            <div>
                <label>From</label>
                <input type="date" id="filter_from">
            </div>
            <div>
                <label>To</label>
                <input type="date" id="filter_to">
            </div>
            <div style="grid-column: span 4;">
                <label>Search</label>
                <input type="text" id="filter_search" placeholder="Search description, category or account">
            </div>
        </div>
        <div class="form-actions">
            <button class="btn btn-success" onclick="loadTransactions()">Apply Filter</button>
        </div>
    </div>

    <div class="card">
        <h3 style="margin-bottom:15px;">Transactions List</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Account</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="transactionTableBody"></tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.getElementById("transactionForm").addEventListener("submit", function(e){
    e.preventDefault();

    const id = document.getElementById("id").value;
    const url = id ? "../ajax/update_transaction.php" : "../ajax/save_transaction.php";
    const formData = new FormData(this);

    fetch(url, {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === "success") {
            showSuccess(data.message);
            resetForm();
            loadTransactions();
        } else {
            showError(data.message);
        }
    });
});

function resetForm() {
    document.getElementById("transactionForm").reset();
    document.getElementById("id").value = "";
    document.getElementById("transaction_date").value = "<?= date('Y-m-d'); ?>";
    document.getElementById("saveBtn").innerText = "Save Transaction";
}

function loadTransactions() {
    const params = new URLSearchParams({
        type: document.getElementById("filter_type").value,
        account_id: document.getElementById("filter_account").value,
        from: document.getElementById("filter_from").value,
        to: document.getElementById("filter_to").value,
        search: document.getElementById("filter_search").value
    });

    fetch("../ajax/fetch_transactions.php?" + params.toString())
    .then(res => res.json())
    .then(data => {
        document.getElementById("transactionTableBody").innerHTML = data.html;
    });
}

function editTransaction(id) {
    fetch("../ajax/get_transaction.php?id=" + id)
    .then(res => res.json())
    .then(data => {
        if (data.status === "success") {
            const row = data.data;
            document.getElementById("id").value = row.id;
            document.getElementById("transaction_type").value = row.transaction_type;
            document.getElementById("category_id").value = row.category_id;
            document.getElementById("account_id").value = row.account_id;
            document.getElementById("amount").value = row.amount;
            document.getElementById("transaction_date").value = row.transaction_date;
            document.getElementById("description").value = row.description;
            document.getElementById("saveBtn").innerText = "Update Transaction";
            window.scrollTo({ top: 0, behavior: "smooth" });
        } else {
            showError(data.message);
        }
    });
}

function deleteTransaction(id) {
    confirmDelete(function() {
        const formData = new FormData();
        formData.append("id", id);

        fetch("../ajax/delete_transaction.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                showSuccess(data.message);
                loadTransactions();
            } else {
                showError(data.message);
            }
        });
    });
}

loadTransactions();
</script>

<?php include "../includes/footer.php"; ?>