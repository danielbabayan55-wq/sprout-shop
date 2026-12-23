<?php $current = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); ?>
<aside class="admin-nav">
    <h3>Admin</h3>
    <a href="/admin" class="<?= $current === '/admin' ? 'active' : '' ?>">Products</a>
    <a href="/admin/dashboard" class="<?= $current === '/admin/dashboard' ? 'active' : '' ?>">Dashboard</a>
    <a href="/account">My Account</a>
</aside>