<?php
include "../config.php";
$pageTitle = "Accounts";
include "../includes/header.php";
include "../includes/sidebar.php";
?>
<div class="content">
    <div class="card">
        <h3 style="margin-bottom:15px;">Add Account</h3>
        <form id="accountForm">
            <div class="grid grid-3">
                <div>
                    <label>Account Name</label>
                    <input type="text" name="account_name" id="account_name" required>
                </div>
                <div>
                    <label>Account Type</label>
                    <select name="account_type" id="account_type" required>
                        <option value="Cash">Cash</option>
                        <option value="Bank">Bank</option>
                        <option value="Mobile Money">Mobile Money</option>
                        <option value="Wallet">Wallet</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div>
                    <label>Opening Balance</label>
                    <input type="number" step="0.01" min="0" name="opening_balance" id="opening_balance" value="0.00" required>
                </div>
            </div>
            <div class="form-actions">
                <button class="btn btn-primary" type="submit">Save Account</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h3 style="margin-bottom:15px;">Accounts List</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Account Name</th>
                        <th>Type</th>
                        <th>Opening Balance</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="accountsTableBody"></tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.getElementById("accountForm").addEventListener("submit", function(e){
    e.preventDefault();
    const formData = new FormData(this);

    fetch("../ajax/save_account.php", {
        method:"POST",
        body:formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === "success") {
            showSuccess(data.message);
            document.getElementById("accountForm").reset();
            document.getElementById("opening_balance").value = "0.00";
            loadAccounts();
        } else {
            showError(data.message);
        }
    });
});

function loadAccounts() {
    fetch("../ajax/fetch_accounts.php")
    .then(res => res.json())
    .then(data => {
        document.getElementById("accountsTableBody").innerHTML = data.html;
    });
}

function deleteAccount(id) {
    confirmDelete(function() {
        const formData = new FormData();
        formData.append("id", id);

        fetch("../ajax/delete_account.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                showSuccess(data.message);
                loadAccounts();
            } else {
                showError(data.message);
            }
        });
    });
}

loadAccounts();
</script>
<?php include "../includes/footer.php"; ?>