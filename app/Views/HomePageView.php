<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OrderFlow | Order Management System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fb;
            color: #1f2937;
            line-height: 1.6;
        }

        /* ---------- Header ---------- */
        header {
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .navbar {
            max-width: 1200px;
            margin: 0 auto;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 22px;
            font-weight: 700;
            color: #2563eb;
            letter-spacing: -0.5px;
        }
        .logo span { color: #1f2937; }

        /* ---------- Hero ---------- */
        .hero {
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            color: #fff;
            padding: 80px 24px;
            text-align: center;
        }
        .hero h1 {
            font-size: 42px;
            margin-bottom: 16px;
            font-weight: 700;
        }
        .hero p {
            font-size: 18px;
            max-width: 640px;
            margin: 0 auto 36px;
            opacity: 0.92;
        }
        .hero-buttons {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-block;
            padding: 14px 34px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.25s ease;
            cursor: pointer;
            border: none;
        }
        .btn-primary {
            background: #ffffff;
            color: #2563eb;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }
        .btn-outline {
            background: transparent;
            color: #ffffff;
            border: 2px solid #ffffff;
        }
        .btn-outline:hover {
            background: #ffffff;
            color: #2563eb;
        }

        /* ---------- Features ---------- */
        .features {
            max-width: 1200px;
            margin: 0 auto;
            padding: 80px 24px;
        }
        .section-title {
            text-align: center;
            margin-bottom: 48px;
        }
        .section-title h2 {
            font-size: 32px;
            color: #111827;
            margin-bottom: 12px;
        }
        .section-title p {
            color: #6b7280;
            font-size: 17px;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
        }
        .feature-card {
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            border: 1px solid #eef2f7;
        }
        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.1);
        }
        .feature-icon {
            width: 52px;
            height: 52px;
            border-radius: 10px;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: #fff;
            margin-bottom: 18px;
        }
        .feature-card h3 {
            font-size: 19px;
            margin-bottom: 10px;
            color: #111827;
        }
        .feature-card p {
            color: #6b7280;
            font-size: 15px;
        }

        /* ---------- Footer ---------- */
        footer {
            background: #111827;
            color: #9ca3af;
            text-align: center;
            padding: 28px 24px;
            font-size: 14px;
        }
        footer a { color: #60a5fa; text-decoration: none; }

        /* ---------- Responsive ---------- */
        @media (max-width: 640px) {
            .hero h1 { font-size: 30px; }
            .hero p { font-size: 16px; }
            .hero { padding: 60px 20px; }
            .features { padding: 60px 20px; }
            .btn { width: 100%; text-align: center; }
            .hero-buttons { flex-direction: column; }
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header>
        <div class="navbar">
            <div class="logo">Order<span>Flow</span></div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Smart Order Management System</h1>
        <p>
            Streamline your entire order lifecycle — from creation to delivery —
            with powerful tools built for growing businesses.
        </p>
        <div class="hero-buttons">
            <a href="<?= 'login' ?>" class="btn btn-primary">Login</a>
            <a href="<?= 'SignUp' ?>" class="btn btn-outline">Sign Up</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="section-title">
            <h2>Everything You Need to Manage Orders</h2>
            <p>Packed with all the essential features to run your business efficiently.</p>
        </div>

        <div class="features-grid">

            <div class="feature-card">
                <div class="feature-icon">📦</div>
                <h3>Order Creation &amp; Tracking</h3>
                <p>Create, update, and track orders in real time from a single dashboard.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">👥</div>
                <h3>Customer Management</h3>
                <p>Store customer details, order history, and contact info securely.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Inventory Control</h3>
                <p>Monitor stock levels, get low-stock alerts, and manage products easily.</p>
            </div>


            <div class="feature-card">
                <div class="feature-icon">📈</div>
                <h3>Reports &amp; Analytics</h3>
                <p>Gain insights into sales, revenue, and performance with detailed reports.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🔐</div>
                <h3>Role-Based Access</h3>
                <p>Secure authentication with role permissions for admins and staff.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        &copy; <?= date('Y') ?> OrderFlow. All rights reserved.
    </footer>

</body>
</html>