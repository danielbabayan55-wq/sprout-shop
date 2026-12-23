<main class="main-page">
    <section class="auth-section">
        <div class="row">
            <div class="col">
                <div class="wrapper">
                    <h1>Create Account</h1>
                </div>
            </div>
        </div>

        <form method="POST" class="auth-card" action="/register">
            <?= Csrf::field() ?>
            <?php if (!empty($errors)): ?>
                <?php foreach ($errors as $err): ?>
                    <p style="color: #B85D19;"><?= htmlspecialchars($err) ?></p>
                <?php endforeach; ?>
            <?php endif; ?>
            <label>
                Name:
                <input type="text" name="name" placeholder="Your Name" required>
            </label>

            <label>
                Email:
                <input type="email" name="email" placeholder="example@gmail.com" required>
            </label>

            <label>
                Password:
                <div class="password-wrap">
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="button" class="toggle-password">👁</button>
                </div>
            </label>

            <label>
                Confirm password:
                <div class="password-wrap">
                    <input type="password" name="password_confirmation" placeholder="Password" required>
                    <button type="button" class="toggle-password">👁</button>
                </div>
            </label>

            <!-- <label class="checkbox-label">
                <input type="checkbox" required class="login">Я соглашаюсь с Условиями и Политикой конфиденциальности
            </label> -->
            <button class="btn dark-btn">Submit</button>
            <a href="/login">Already have an account? Log In</a>
        </form>
    </section>
</main>