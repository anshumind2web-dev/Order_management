
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OrderFlow | Order Management System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Verdana, sans-serif;
            background-color: #f5f6fa;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header */
        header {
            background-color: #1e3a5f;
            padding: 20px 40px;
        }

        .logo {
            color: white;
            font-size: 24px;
            font-weight: bold;
        }

        /* Main Section */
        .main-section {
            text-align: center;
            padding: 55px 20px;
            background-color: #e8eef5;
        }

        .main-section h1 {
            font-size: 32px;
            color: #1e3a5f;
            margin-bottom: 15px;
        }

        .main-section p {
            font-size: 16px;
            color: #555;
            margin-bottom: 25px;
        }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .btn {
            padding: 11px 30px;
            text-decoration: none;
            background-color: #1e3a5f;
            color: white;
            border-radius: 4px;
            font-size: 15px;
        }

        /* Features */
        .features {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 45px 30px;
            flex: 1;
        }

        .features h2 {
            color: #1e3a5f;
            font-size: 26px;
            margin-bottom: 25px;
            text-align: center;
        }

        .feature-list {
            list-style: none;
        }

        .feature-list li {
            background-color: white;
            border: 1px solid #ddd;
            padding: 20px 25px;
            margin-bottom: 15px;
            border-radius: 4px;
            line-height: 1.7;
        }

        .feature-list h3 {
            color: #1e3a5f;
            font-size: 18px;
            margin-bottom: 7px;
        }

        .feature-list p {
            color: #555;
            font-size: 14px;
        }

        /* Footer */
        footer {
            background-color: #1e3a5f;
            color: white;
            text-align: center;
            padding: 18px;
            margin-top: auto;
        }

        /* Responsive */
        @media (max-width: 500px) {
            .main-section h1 {
                font-size: 25px;
            }

            .buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 150px;
                text-align: center;
            }

            .features {
                padding: 30px 15px;
            }
        }

    </style>
</head>

<body>

    <!-- Header -->
    <header>
        <div class="logo">OrderFlow</div>
    </header>

    <!-- Main Section -->
    <section class="main-section">

        <h1>Order Management System</h1>

        <p>
            Manage your orders, customers and products easily
            with our Order Management System.
        </p>

        <div class="buttons">
            <a href="<?= 'login' ?>" class="btn">Login</a>
            <a href="<?= 'SignUp' ?>" class="btn">Sign Up</a>
        </div>

    </section>

    <!-- Features Section -->
    <section class="features">

        <h2>Features</h2>

        <ul class="feature-list">

            <li>
                <h3>Order Management</h3>
                <p>
                    Create new orders and manage existing orders from one place.
                    Update order information, check the current status and keep
                    track of orders throughout the process, from creation to delivery.
                </p>
            </li>

            <li>
                <h3>Customer Management</h3>
                <p>
                    Store and manage customer information such as name, email,
                    phone number and address. View customer details and maintain
                    their order history for easy access whenever required.
                </p>
            </li>

            <li>
                <h3>Inventory Management</h3>
                <p>
                    Maintain product information and keep track of available stock.
                    Add new products, update product details and monitor stock
                    quantities to manage inventory properly.
                </p>
            </li>

            <li>
                <h3>Reports and Order Details</h3>
                <p>
                    View order information and check business activities.
                    Access order records and monitor important details to
                    understand how the business is performing.
                </p>
            </li>

            <li>
                <h3>User Authentication</h3>
                <p>
                    Users can register and log in to the system using their
                    credentials. Session management and role-based access help
                    ensure that users can access only the sections allowed
                    for their account.
                </p>
            </li>

        </ul>

    </section>

    <!-- Footer -->
    <footer>
        &copy; <?= date('Y') ?> OrderFlow. All rights reserved.
    </footer>

</body>
</html>
