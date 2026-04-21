<?php
include "../config.php";
$pageTitle = "Categories";
include "../includes/header.php";
include "../includes/sidebar.php";
?>
<div class="content">
    <div class="card">
        <h3 style="margin-bottom:15px;">Add Category</h3>
        <form id="categoryForm">
            <div class="grid grid-2">
                <div>
                    <label>Category Name</label>
                    <input type="text" name="category_name" id="category_name" required>
                </div>
                <div>
                    <label>Category Type</label>
                    <select name="category_type" id="category_type" required>
                        <option value="Income">Income</option>
                        <option value="Expense">Expense</option>
                        <option value="Both">Both</option>
                    </select>
                </div>
            </div>
            <div class="form-actions">
                <button class="btn btn-primary" type="submit">Save Category</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h3 style="margin-bottom:15px;">Categories List</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category</th>
                        <th>Type</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="categoriesTableBody"></tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.getElementById("categoryForm").addEventListener("submit", function(e){
    e.preventDefault();
    const formData = new FormData(this);

    fetch("../ajax/save_category.php", {
        method:"POST",
        body:formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === "success") {
            showSuccess(data.message);
            document.getElementById("categoryForm").reset();
            loadCategories();
        } else {
            showError(data.message);
        }
    });
});

function loadCategories() {
    fetch("../ajax/fetch_categories.php")
    .then(res => res.json())
    .then(data => {
        document.getElementById("categoriesTableBody").innerHTML = data.html;
    });
}

function deleteCategory(id) {
    confirmDelete(function() {
        const formData = new FormData();
        formData.append("id", id);

        fetch("../ajax/delete_category.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                showSuccess(data.message);
                loadCategories();
            } else {
                showError(data.message);
            }
        });
    });
}

loadCategories();
</script>
<?php include "../includes/footer.php"; ?>