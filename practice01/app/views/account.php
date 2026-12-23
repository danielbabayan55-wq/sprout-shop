<main class="inner-page container">
    <section class="auth-section">
        <div class="auth-card">
            <h1>My Account</h1>

            <div>
                <p><strong>Name: </strong><?= htmlspecialchars($_SESSION['user']['name'] ?? '') ?></p>
                <p><strong>Email: </strong><?= htmlspecialchars($_SESSION['user']['email'] ?? '') ?></p>
                <p><strong>Role: </strong><?= htmlspecialchars($_SESSION['user']['role'] ?? '') ?></p>
            </div>

            <div class="row">
                <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                    <a href="/admin" class="dark-btn">Admin Panel</a>
                <?php endif; ?>
                <a href="/allproducts" class="btn">All Products</a>
                <a href="/cart" class="btn">Cart</a>
                <form action="/logout" method="POST">
                    <?= Csrf::field() ?>
                    <button type="submit" class="btn-secondary">Log Out</button>
                </form>
            </div>
        </div>
    </section>
</main>