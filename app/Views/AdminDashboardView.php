
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OrderFlow - Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Verdana, sans-serif;
            background-color: #f5f6fa;
            color: #1e3a5f;
            min-height: 100vh;
        }

       

        /* Main Dashboard */
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 35px auto;
        }

        /* Welcome Section */
        .welcome {
            background-color: white;
            border: 1px solid #d1d9e2;
            padding: 25px;
            margin-bottom: 25px;
        }

        .welcome h1 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .welcome p {
            font-size: 14px;
            color: #526579;
        }

        /* Statistics Boxes */
        .stats {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-box {
            flex: 1;
            background-color: white;
            border: 1px solid #d1d9e2;
            padding: 25px;
        }

        .stat-box h3 {
            font-size: 14px;
            margin-bottom: 18px;
            color: #526579;
        }

        .stat-box h2 {
            font-size: 30px;
            color: #1e3a5f;
        }

        /* Top Products Section */
        .products-section {
            background-color: white;
            border: 1px solid #d1d9e2;
            padding: 25px;
        }

        .products-section h2 {
            font-size: 18px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #d1d9e2;
            padding: 13px;
            text-align: left;
            font-size: 13px;
        }

        th {
            background-color: #e8eef5;
            color: #1e3a5f;
        }

        td {
            background-color: white;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            color: #526579;
        }

        /* Responsive */
        @media (max-width: 700px) {

            header {
                flex-direction: column;
                gap: 20px;
                padding: 20px;
            }

            nav {
                flex-wrap: wrap;
                justify-content: center;
            }

            .stats {
                flex-direction: column;
            }

            .container {
                width: 95%;
            }

            .products-section {
                overflow-x: auto;
            }
        }

    </style>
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
