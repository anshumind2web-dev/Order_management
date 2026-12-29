
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    header {
        width: 100%;
        padding: 20px 40px;
        background-color: white;
        border-bottom: 1px solid #d1d9e2;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    header h2 {
        font-size: 22px;
        color: #1e3a5f;
    }

    nav {
        display: flex;
        gap: 12px;
    }

    nav a {
        text-decoration: none;
        color: #1e3a5f;
        background-color: #e8eef5;
        border: 1px solid #cbd5e1;
        padding: 10px 16px;
        font-size: 13px;
        border-radius: 3px;
    }

    nav a.active {
        background-color: #1e3a5f;
        color: white;
    }
</style>

<header>
    <h2>OrderFlow </h2>

    <nav>
        <a href="<?= 'Dashboard' ?>">Dashboard</a>
        <a href="<?= 'Products' ?>">Products</a>
        <a href="#">Orders</a>
        <a href="#">Settings</a>
        <a href="<?= 'Logout' ?>">Logout</a>
    </nav>
</header>
