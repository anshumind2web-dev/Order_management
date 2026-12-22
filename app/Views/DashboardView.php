
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            color: black;
            min-height: 100vh;
        }

        /* Header */
        header {
            width: 100%;
            padding: 20px 40px;
            background-color: white;
            border-bottom: 1px solid black;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            font-size: 22px;
        }

        /* Navigation */
        nav {
            display: flex;
            gap: 12px;
        }

        nav a {
            text-decoration: none;
            color: black;
            background-color: white;
            border: 1px solid black;
            border-radius: 4px;
            padding: 9px 18px;
            font-size: 14px;
            transition: 0.2s;
        }

        nav a:hover {
            background-color: #d3d3d3;
            color: black;
        }

        /* Dashboard Container */
        .dashboard {
            background-color: white;
            border: 1px solid black;
            padding: 40px;
            width: 90%;
            max-width: 500px;
            text-align: center;
            border-radius: 6px;
            margin: 60px auto;
        }

        h1 {
            margin-bottom: 30px;
            border-bottom: 1px solid black;
            padding-bottom: 15px;
        }

        /* User Details */
        .details {
            line-height: 2.5;
            font-size: 17px;
            text-align: left;
        }

        .details p {
            border-bottom: 1px solid #ddd;
            padding: 5px 0;
        }

        .details strong {
            display: inline-block;
            width: 140px;
        }

        /* Responsive */
        @media (max-width: 600px) {
            header {
                flex-direction: column;
                gap: 20px;
                padding: 20px;
            }

            nav {
                flex-wrap: wrap;
                justify-content: center;
            }

            .dashboard {
                margin: 30px auto;
                padding: 25px;
            }
        }

    </style>
</head>

<body>

    <!-- Header -->
    <header>

        <h2>Dashboard</h2>

        <nav>

            <?php if ($user_type == 1): ?>

                <a href="list_stores">All Stores</a>
                <a href="list_products">All Products</a>
                <a href="Userdata">All Clients</a>

            <?php elseif ($user_type == 2): ?>

                <a href="supplier.php">Supplier</a>
                <a href="orders.php">Orders</a>

            <?php endif; ?>
                <a href="logout">logout</a>
        </nav>

    </header>


    <!-- Dashboard Content -->
    <div class="dashboard">

        <h1>Welcome!</h1>

        <div class="details">

            <p>
                <strong>Name:</strong>
                <?= esc($data['firstName']." ".$data['lastName']) ?>
            </p>

            <p>
                <strong>Email:</strong>
                <?= esc($data['email']) ?>
            </p>

            <p>
                <strong>Phone Number:</strong>
                <?= esc($data['phoneNumber']) ?>
            </p>

            <p>
                <strong>Date of Birth:</strong>
                <?= esc($data['dateOfBirth']) ?>
            </p>

            <p>
                <strong>Status:</strong>
                <?= $data['is_deleted'] == 0 ? "Active Account" : "Deleted Account" ?>
            </p>

        </div>

    </div>

</body>
</html>
