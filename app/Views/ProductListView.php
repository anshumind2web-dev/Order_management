
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Products</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Verdana, sans-serif;
            background: #f5f6fa;
            color: #1e3a5f;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 18px 22px;
            border: 1px solid #d1d9e2;
            margin-bottom: 20px;
        }

        h2 {
            margin: 0;
        }

        .add-btn {
            background: #1e3a5f;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
        }

        .welcome {
            font-size: 13px;
            margin-top: 8px;
        }

        .filter-section,
        .table-section {
            background: white;
            padding: 20px;
            border: 1px solid #d1d9e2;
            margin-bottom: 20px;
        }

        .filter-grid {
            display: flex;
            align-items: flex-end;
            gap: 12px;
            width: 100%;
        }

        .filter-item {
            flex: 1;
            min-width: 0;
        }

        .filter-item label {
            display: block;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .filter-item input,
        .filter-item select {
            width: 100%;
            height: 38px;
            padding: 10px;
            border: 1px solid #ccd5df;
            background: white;
            color: #1e3a5f;
        }

        .filter-buttons {
            display: flex;
            gap: 8px;
        }

        .filter-buttons .btn {
            margin-top: 0;
            height: 38px;
            white-space: nowrap;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            margin-top: 18px;
            text-decoration: none;
            font-family: Verdana, sans-serif;
            font-size: 12px;
        }

        .search-btn {
            background: #1e3a5f;
            color: white;
        }

        .reset-btn {
            background: #e8eef5;
            color: #1e3a5f;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 13px 10px;
            border-bottom: 1px solid #e1e6ed;
            text-align: left;
            font-size: 12px;
        }

        th {
            background: #e8eef5;
        }

        .product-img {
            width: 38px;
            height: 38px;
            object-fit: cover;
            border: 1px solid #d1d9e2;
        }

        .status {
            padding: 5px 8px;
            font-size: 11px;
        }

        .active {
            background: #e2f3e8;
            color: #267343;
        }

        .inactive {
            background: #fce8e8;
            color: #a52a2a;
        }

        .out-stock {
            background: #fff1d6;
            color: #946000;
        }

        .action a {
            text-decoration: none;
            margin-right: 8px;
        }

        .edit {
            color: #1e3a5f;
        }

        .delete {
            color: #b42318;
        }

        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            font-size: 12px;
        }

        .pages a {
            display: inline-block;
            padding: 8px 11px;
            text-decoration: none;
            color: #1e3a5f;
            border: 1px solid #d1d9e2;
            margin-left: 4px;
        }

        .pages .selected {
            background: #1e3a5f;
            color: white;
        }

        @media(max-width: 900px) {
            .filter-grid {
                flex-wrap: wrap;
            }

            .filter-item {
                flex-basis: 40%;
            }
        }

        @media(max-width: 500px) {
            .filter-grid {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-item {
                width: 100%;
                flex-basis: 100%;
            }

            .filter-buttons {
                width: 100%;
            }

            .header {
                align-items: flex-start;
                gap: 12px;
                flex-direction: column;
            }

            .pagination {
                flex-direction: column;
                gap: 15px;
            }
        }

        /* Modal CSS */

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
            overflow-y: auto;
        }

        /* .modal:target,
        .modal.show {
            display: flex;
        } */

        .modal-content {
            background: white;
            padding: 25px;
            width: 400px;
            max-height: 90vh;
            overflow-y: auto;
            border-radius: 5px;
        }

        .modal-content input,
        .modal-content select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
        }

        .close {
            float: right;
            text-decoration: none;
            font-size: 24px;
        }
    </style>
</head>

<body>

<?= view('header') ?>

<!-- Header -->

<div class="header">
    <div>
        <h2>Products</h2>
        <div class="welcome">Welcome, Admin</div>
    </div>

    <a href="#addProduct" class="add-btn">+ Add Product</a>
</div>


<!-- Add Product Modal -->

<div id="addProduct" class="modal " onclick="return OpenModal()">

    <div class="modal-content">

        <a href="<?= base_url('Products') ?>" class="close">&times;</a>

        <h2>Add Product</h2>

        <form action="<?= base_url('Products/Add') ?>" method="POST">

            <label>Product Name</label>
            <?= $errors['name'] ?? '' ?>

            <input type="text" name="name"
                   value="<?= esc($data['name'] ?? '') ?>">

            <label>Price</label>
            <?= $errors['price'] ?? '' ?>

            <input type="number" name="price"
                   value="<?= esc($data['price'] ?? '') ?>">

            <label>Stock</label>
            <?= $errors['stock'] ?? '' ?>

            <input type="number" name="stock"
                   value="<?= esc($data['stock'] ?? '') ?>">

            <label>Client</label>
            <?= $errors['client'] ?? '' ?>

            <select name="client" id="client">

                <?php foreach ($clientList as $client): ?>

                    <option value="<?= $client['id'] ?>"
                        <?= (($data['client'] ?? '') == $client['id']) ? 'selected' : '' ?>>

                        <?= esc($client['firstName']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <label>Product Type</label>

            <select name="category">

                <option value="">All Types</option>

                <?php foreach ($categoryList as $category): ?>

                    <option value="<?= esc($category['category']) ?>"
                        <?= ($filters['category'] ?? '') == $category['category'] ? 'selected' : '' ?>>

                        <?= esc($category['category']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <label>Status</label>
            <?= $errors['status'] ?? '' ?>

            <select name="status" id="status">

                <option value="1"
                    <?= (($data['status'] ?? '1') == '1') ? 'selected' : '' ?>>
                    Available
                </option>

                <option value="0"
                    <?= (($data['status'] ?? '') == '0') ? 'selected' : '' ?>>
                    Not Available
                </option>

            </select>

            <button type="submit">Submit</button>

        </form>

    </div>

</div>


<!-- Search and Filters -->

<form action="<?= base_url('Products') ?>" method="GET">

    <div class="filter-section">

        <div class="filter-grid">

            <!-- Product Name Search -->

            <div class="filter-item">

                <label>Search Product</label>

                <input type="text"
                       name="search"
                       placeholder="Enter product name..."
                       value="<?= esc($filters['search'] ?? '') ?>">

            </div>


            <!-- Client Filter -->

            <div class="filter-item">

                <label>Client</label>

                <select name="client">

                    <option value="">All Clients</option>

                    <?php foreach ($clientList as $client): ?>

                        <option value="<?= $client['id'] ?>"
                            <?= ($filters['client'] ?? '') == $client['id'] ? 'selected' : '' ?>>

                            <?= esc($client['firstName']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <!-- Category Filter -->

            <div class="filter-item">

                <label>Product Type</label>

                <select name="category">

                    <option value="">All Types</option>

                    <?php foreach ($categoryList as $category): ?>

                        <option value="<?= esc($category['category']) ?>"
                            <?= ($filters['category'] ?? '') == $category['category'] ? 'selected' : '' ?>>

                            <?= esc($category['category']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <!-- Status Filter -->

            <div class="filter-item">

                <label>Status</label>

                <select name="status">

                    <option value="">All</option>

                    <option value="1"
                        <?= ($filters['status'] ?? '') === '1' ? 'selected' : '' ?>>
                        Active
                    </option>

                    <option value="0"
                        <?= ($filters['status'] ?? '') === '0' ? 'selected' : '' ?>>
                        Inactive
                    </option>

                </select>

            </div>


            <!-- Buttons -->

            <div class="filter-buttons">

                <button type="submit" class="btn search-btn">
                    Search
                </button>

                <a href="<?= base_url('Products') ?>" class="btn reset-btn">
                    Reset
                </a>

            </div>

        </div>

    </div>

</form>


<!-- Product Table -->

<div class="table-section">

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>
                    <th>IMAGE</th>
                    <th>PRODUCT NAME</th>
                    <th>CLIENT</th>
                    <th>STOCK QTY</th>
                    <th>PRICE</th>
                    <th>STATUS</th>
                    <th>ACTION</th>
                </tr>

            </thead>

            <tbody>

                <?php if (!empty($products)): ?>

                    <?php foreach ($products as $product): ?>

                        <tr>

                            <td>
                                <div style="font-weight:bold; text-align:center;">
                                    <?= esc($product['file_name']) ?>
                                </div>
                            </td>

                            <td>
                                <?= esc($product['name']) ?>
                            </td>

                            <td>
                                <?= esc($product['user_id']) ?>
                            </td>

                            <td>
                                <?= ($product['stock'] == 0) ? 'Out Of Stock' : $product['stock'] ?>
                            </td>

                            <td>
                                <?= number_format($product['price'], 2) ?>
                            </td>

                            <td style="color: <?= ($product['status'] == 1) ? 'green' : 'red' ?>;">

                                <?= ($product['status'] == 1) ? 'Active' : 'Inactive' ?>

                            </td>

                            <td class="action">

                                <a href="#editProduct<?= $product['id'] ?>" class="edit">
                                    Edit
                                </a>

                                <a href="<?= base_url('Products/Delete?id=' . $product['id']) ?>"
                                   class="delete">
                                    Delete
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" style="text-align:center;">
                            No products found.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>


<!-- Edit Product Modals -->

<?php if (!empty($products)): ?>

    <?php foreach ($products as $product): ?>

        <div id="editProduct<?= $product['id'] ?>" class="modal">

            <div class="modal-content">

                <a href="<?= base_url('Products') ?>" class="close">
                    &times;
                </a>

                <h2>Edit Product</h2>

                <form action="<?= base_url('Products/Update') ?>" method="POST">

                    <input type="hidden" name="id"
                           value="<?= $product['id'] ?>">

                    <label>Product Name</label>

                    <input type="text" name="name"
                           value="<?= esc($product['name']) ?>" required>


                    <label>Price</label>

                    <input type="number" name="price"
                           value="<?= esc($product['price']) ?>" required>


                    <label>Stock</label>

                    <input type="number" name="stock"
                           value="<?= esc($product['stock']) ?>" required>


                    <label>Client</label>

                    <select name="client">

                        <?php foreach ($clientList as $client): ?>

                            <option value="<?= $client['id'] ?>"
                                <?= ($product['user_id'] == $client['id']) ? 'selected' : '' ?>>

                                <?= esc($client['firstName']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>


                    <label>Product Type</label>

                    <select name="category">

                        <?php foreach ($categoryList as $category): ?>

                            <option value="<?= esc($category['category']) ?>"
                                <?= ($product['category'] == $category['category']) ? 'selected' : '' ?>>

                                <?= esc($category['category']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>


                    <label>Status</label>

                    <select name="status">

                        <option value="1"
                            <?= ($product['status'] == 1) ? 'selected' : '' ?>>
                            Available
                        </option>

                        <option value="0"
                            <?= ($product['status'] == 0) ? 'selected' : '' ?>>
                            Not Available
                        </option>

                    </select>


                    <button type="submit">Update Product</button>

                </form>

            </div>

        </div>

    <?php endforeach; ?>

<?php endif; ?>

<script src="<?= base_url('assets/js/script.js') ?>"></script>
</body>
</html>
