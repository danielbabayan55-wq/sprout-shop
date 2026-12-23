<main class="inner-page">
    <section>
        <div class="container">
            <h1>Your Cart</h1>
            <a href="/allproducts">← Continue Shopping</a>


            <div class="row cart-layout">
                <div class="col cart-items">
                    <div class="wrapper">
                        <?php if (empty($cart)): ?>
                            <p>Your cart is empty.</p>
                        <?php else: ?>
                            <?php foreach ($cart as $item): ?>
                                <div class="cart-item">
                                    <picture>
                                        <img src="<?= htmlspecialchars($item['img']) ?>"
                                            alt="<?= htmlspecialchars($item['title']) ?>">
                                    </picture>
                                    <h3><?= htmlspecialchars($item['title']) ?></h3>
                                    <form action="/cart/update" method="POST" style="display: contents;">
                                        <?= Csrf::field() ?>
                                        <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                        <label><input type="number" name="qty" value="<?= (int) $item['qty'] ?>" min="1"
                                                data-price="<?= $item['price'] ?>"></label>
                                    </form>
                                    <p>$<?= number_format($item['price'] * $item['qty'], 2) ?></p>
                                    <form action="/cart/remove" method="POST">
                                        <?= Csrf::field() ?>
                                        <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                        <button type="submit" class="remove-btn">Remove</button>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- <div class="h-line"></div> -->
                <div class="col cart-summary">
                    <div class="wrapper">
                        <div>
                            <h2>Order Summary</h2>
                        </div>
                        <div class="flex justify-between">
                            <span>Subtotal:</span>
                            <span class="cart-subtotal">$<?= number_format($total, 2) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="flex justify-between">Shipping:</span>
                            <span>Free</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Total:</span>
                            <span class="cart-total">$<?= number_format($total, 2) ?></span>
                        </div>
                    </div>
                    <?php if (!empty($cart)): ?>
                        <form action="/cart/checkout" method="POST">
                            <?= Csrf::field() ?>
                            <button class="checkout-btn" style="width: 100%;">Checkout</button>
                        </form>
                    <?php endif; ?>
                </div>

                <!-- <span><i class="fa-solid fa-lock"></i> Secure checkout</span> -->
            </div>
        </div>
    </section>
</main>