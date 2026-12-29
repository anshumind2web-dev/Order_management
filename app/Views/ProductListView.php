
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

        .search-box {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccd5df;
            margin: 8px 0 15px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        label {
            display: block;
            font-size: 12px;
            margin-bottom: 7px;
        }

        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccd5df;
            background: white;
            color: #1e3a5f;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            margin-top: 18px;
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

        @media(max-width: 800px) {
            .filter-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 500px) {
            .filter-grid {
                grid-template-columns: 1fr;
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
}

.modal:target {
    display: flex;
}

.modal-content  {
    background: white;
    padding: 25px;
    width: 400px;
    border-radius: 5px;
}
.modal.show {
    display: flex;
}
.modal-content input, select{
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
<?= view('header')?>
    <!-- Header -->
    <div class="header">
        <div>
            <h2>Products    </h2>
            <div class="welcome">Welcome, Admin</div>
        </div>

        <a href="#addProduct" class="add-btn">+ Add Product</a>
    </div>
        <div id="addProduct" class="modal <?= !empty($openModal) ? 'show' : '' ?>">
    <div class="modal-content">

        <a href="#" class="close">&times;</a>

        <h2>Add Product</h2>
   
        <form action="<?= base_url('Products/Add') ?>" id="addProduct" method="POST">

            <label>Product Name</label>
             <?php echo $errors['name']??'';?>
            <input type="text" name="name" >
           
            <label>Price</label>
            <?php echo $errors['price']??'';?>
            <input type="number" name="price" >

            <label>Stock</label>
            <?php echo $errors['stock']??'';?>
            <input type="number" name="stock" >

            <label >Client</label>
            <?php echo $errors['client']??'';?>
            <select name="client" id="client">
        

                <?php foreach ($clientList as $client): ?>
                <option value="<?= $client['id'] ?>">
                <?= esc($client['firstName']) ?>
            </option>
            <?php endforeach; ?>
            
                </select>

            <label >Status</label>
            <?php echo $errors['status']??'';?>
            <select name="status" id="status">
                <option value="1">Available</option>
                <option value="0">Not Available</option>
            </select>
            <button type="submit">Submit</button>
        </form>

    </div>
</div>
    <!-- Search and Filters -->
    <div class="filter-section">

        <label>Search</label>

        <input
            type="text"
            class="search-box"
            placeholder="Name or SKU"
        >

        <div class="filter-grid">
        
            <div>
                <label>Client</label>
                <select>
                    <option>All Clients</option>
                    <option>Rahul Traders</option>
                    <option>Sharma Electronics</option>
                    <option>Singh Gadgets</option>
                    <option>Gupta Home Store</option>
                    <option>Mehta Furniture</option>
                </select>
            </div>

            <div>
                <label>Product Type</label>
                <select>
                    <option>All Types</option>
                    <option>Electronics</option>
                    <option>Accessories</option>
                    <option>Furniture</option>
                </select>
            </div>

            <div>
                <label>Status</label>
                <select>
                    <option>All</option>
                    <option>Active</option>
                    <option>Inactive</option>
                    <option>Out of Stock</option>
                </select>
            </div>

            <div>
                <label>Has Order</label>
                <select>
                    <option>All</option>
                    <option>Yes</option>
                    <option>No</option>
                </select>
            </div>

        </div>

        <button class="btn search-btn">Search</button>
        <button class="btn reset-btn">Reset</button>

    </div>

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

                    <?php
                    // print_r($products);
                    // exit;
                    ?>

                    <?php foreach ($products as $product): ?>

                        <tr>
                            <td>
                                <div style="font-weight:bold; text-align:center;">
                                    <?= esc($product['file_name']) ?>
                                </div>
                            </td>

                            <td><?= esc($product['name']) ?></td>

                            <td><?= esc($product['user_id']) ?></td>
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
                                <a href="#" class="edit">Edit</a>
                                <a href="#" class="delete">Delete</a>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>
        </div>

        <!-- Pagination
        <div class="pagination">

            <div>
                Showing 1-15 of 186 products
            </div>

            <div class="pages">
                <a href="#">«</a>
                <a href="#" class="selected">1</a>
                <a href="#">2</a>
                <a href="#">3</a>
                <a href="#">...</a>
                <a href="#">13</a>
                <a href="#">»</a>
            </div> -->

        </div>

    </div>

</body>
</html>
