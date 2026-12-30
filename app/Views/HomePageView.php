
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OrderFlow | Order Management System</title>

   

   <link rel="stylesheet" href=<?= base_url('assets/css/style.css')?>>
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
            <a href="<?= 'Login' ?>" class="btn">Login</a>
            <a href="<?= 'signUp' ?>" class="btn">Sign Up</a>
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
