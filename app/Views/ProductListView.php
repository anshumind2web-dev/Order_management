
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Products</title>
    <link rel="stylesheet" href=<?=base_url('/assets/Css/style.css')?>>
  
</head>

<body>

<?= view('header') ?>

<!-- Header -->

<div class="header">
    <div>
        <h2>Products</h2>
        <div class="welcome">Welcome, Admin</div>
    </div>

    <button type="button"
        class="add-btn"
        onclick="openModal('addProduct')">
    + Add Product
</button>
</div>


<!-- Add Product Modal -->

<div id="addProduct" class="modal">

    <div class="modal-content">

        <a href="javascript:void(0)" class="close" onclick="closeModal('addProduct')">
            &times;
        </a>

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

            <div class="filter-item">

                <label>Search Product</label>

                <input type="text"
                       name="search"
                       placeholder="Enter product name..."
                       value="<?= esc($filters['search'] ?? '') ?>">

            </div>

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
                    <th>No.</th>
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
                                <?= ++$filters['offset'] ?>
                            </td>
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

                                <button type="button" class="edit"onclick="openModal('editProduct<?= $product['id'] ?>')">
                                    Edit
                                </button>

                                <a href="<?= base_url('Products/Delete/' . $product['id']) ?>"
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
<div class="pagination">
        <?php
            $currentPage = $pagination['page'];
            $totalPage = $pagination['totalPage'];
            ?>

            <?php if ($currentPage > 1): ?>
                    <a href="<?= base_url('Products') ?>?search=<?= $_GET['search'] ?? '' ?>&client=<?= $_GET['client'] ?? '' ?>&category=<?= $_GET['category']??''?>&status=<?=$_GET['status']??''?>&page=<?= $currentPage - 1 ?>">
                        Previous
                    </a>
                <?php endif; ?>


                <?php for (
                    $i = max(1, $currentPage - 1);
                    $i <= min($totalPage, $currentPage + 1);
                    $i++
                ): ?>

                    <a href="<?= base_url('Products') ?>?search=<?= $_GET['search'] ?? '' ?>&client=<?= $_GET['client'] ?? '' ?>&category=<?= $_GET['category']??''?>&status=<?=$_GET['status']??''?>&page=<?= $i ?>"
                    class="<?= ($currentPage == $i) ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>

                <?php endfor; ?>


                <?php if ($currentPage < $totalPage): ?>
                    <a href="<?= base_url('Products') ?>?search=<?= $_GET['search'] ?? '' ?>&client=<?= $_GET['client'] ?? '' ?>&category=<?= $_GET['category']??''?>&status=<?=$_GET['status']??''?>&page=<?= $currentPage + 1 ?>">
                        Next
                    </a>
                <?php endif; ?>
</div>
    </div>
<h4>Showing page <?= $currentPage?> of <?= $totalPage ?></h4>
</div>



<!-- Edit Product Modals -->

<?php if (!empty($products)): ?>

    <?php foreach ($products as $product): ?>

        <div id="editProduct<?= $product['id'] ?>" class="modal">

            <div class="modal-content">

                <button type="button"
                class="close"
                onclick="closeModal('editProduct<?= $product['id'] ?>')">
                &times;
                </button>

                <h2>Edit Product</h2>

                <form action="<?= base_url('Products/Update') ?>" method="POST">
                    <input type="hidden" name="page" value="<?= esc($pagination['page']) ?>">

                    <input type="hidden" name="id"
                           value="<?= $product['id'] ?>">

                    <label>Product Name</label>

                    <input type="text" name="name"
                           value="<?= esc($product['name']) ?>" >

                    <label>Price</label>

                    <input type="number" name="price"
                           value="<?= esc($product['price']) ?>" >

                    <label>Stock</label>

                    <input type="number" name="stock"
                           value="<?= esc($product['stock']) ?>" >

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

<script src="<?= base_url('assets/Js/script.js') ?>"></script>
<?php if (!empty($openModal)): ?>
    <script>
        openModal('addProduct');
    </script>
<?php endif; ?>

</body>
</html>
