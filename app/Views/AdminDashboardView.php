
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OrderFlow - Dashboard</title>

    <link rel="stylesheet" href=<?= base_url('assets/Css/style.css')?>>
</head>

<body>

  <?= view('header') ?>

    <div class="container">

        <!-- 2. Welcome Section -->
        <section class="welcome">

            <h1>
                Welcome,
                <?= esc($data['firstName']) ?>!
            </h1>

            <p>
                Welcome to your OrderFlow Admin dashboard.
                Here you can manage your products and orders.
            </p>

        </section>


        <!-- 3. Total Products and Total Orders -->
        <section class="stats">

            <div class="stat-box">

                <h3>Total Products</h3>

                <h2>
                    <?= esc($count ?? 0) ?>
                </h2>

            </div>


            <div class="stat-box">

                <h3>Total Orders</h3>

                <h2>
                    <?= esc($orderCount ?? 0) ?>
                </h2>

            </div>

        </section>


        <!-- 4. Top 5 Products by Orders -->
        <section class="products-section">

            <h2>Top 5 Clients</h2>

<table>
    <thead>
        <tr>
            <th>Rank</th>
            <th>Client Name</th>
            <th>Total Sales</th>
            <th>Orders</th>
            <th>Products</th>
            <th>Quantity Sold</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        <?php if (!empty($rank)): ?>

            <?php foreach ($rank as $index => $row): ?>

                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= esc($row['firstName']) ?></td>
                    <td><?= esc($row['total_sales']) ?></td>
                    <td><?= esc($row['total_orders']) ?></td>
                    <td><?= esc($row['total_products']) ?></td>
                    <td><?= esc($row['total_quantity']) ?></td>
                    <td><?php if(($row['status'])==0){
                        echo 'Active';
                    }elseif(($row['status'])==1){
                        echo 'Inactive';
                    }else{
                        echo 'Undefined';
                    } ?></td>
                    </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="6" class="no-data">
                    No records found.
                </td>
            </tr>

        <?php endif; ?>
    </tbody>
</table>
        </section>
                  
    </div>

</body>
</html>
