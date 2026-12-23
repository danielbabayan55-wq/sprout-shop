<main class="main-page">
    <section class="auth-section">
        <div class="row">
            <div class="col">
                <div class="wrapper">
                    <h1>Log In</h1>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="wrapper">
                    <form method="POST" class="auth-card" action="/login">
                        <?= Csrf::field() ?>
                        <?php if (!empty($error)): ?>
                            <p class="color: #B85D19;"><?= htmlspecialchars($error) ?></p>
                        <?php endif; ?>
                        <p>Join the Sprout plant community</p>
                        <label>Email:
                            <input type="email" name="email" placeholder="example@gmail.com">
                        </label>
                        <label>
                            Password:
                            <div class="password-wrap">
                                <input type="password" name="password" placeholder="Password" required>
                                <button type="button" class="toggle-password">👁</button>
                            </div>
                        </label>
                        <button class="btn dark-btn">Submit</button>
                        <a href="/register">Don't have an account? Sign Up</a>
                        <a href="https://www.facebook.com" class="social-btn">
                            <i class="fa-brands fa-facebook"></i>Facebook
                        </a>
                        <a href="https://www.google.com" class="social-btn">
                            <i class="fa-brands fa-google"></i>Google
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>