<main>
    <section>
        <div class="container">
            <div class="product-detail">
                <div class="product-gallery">
                    <picture>
                        <img id="main-product-img" src="<?= htmlspecialchars($product['img']) ?>"
                            alt="<?= htmlspecialchars($product['title']) ?>">
                    </picture>
                    <div class="product-thumbs">
                        <picture>
                            <img src="<?= htmlspecialchars($product['img']) ?>" alt="" class="active">
                        </picture>
                        <?php if (!empty($product['img2'])): ?>
                            <picture>
                                <img src="<?= htmlspecialchars($product['img2']) ?>" alt="">
                            </picture>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="product-info">
                    <h1><?= htmlspecialchars($product['title']) ?></h1>
                    <p class="price">$<?= number_format($product['price'], 2) ?></p>
                    <?php if ((int)$product['category_id'] === 2): ?>
                        <?php $colors = match ((int)$product['id']){
                            5   =>  ['Graphite', '#2E2E2E', 'Bronze', '#8B6548'],
                            12  =>  ['Brown', 'brown', 'Light Blue', '#8FA8B8'],
                            default  => ['Bronze', '#8B6548', 'Green', 'green'],
                        } ?>
                    <label>Color: <span id="color-name"><?= $colors[0] ?></span></label>
                    <div class="color-options">
                        <button type="button" class="color-dot active" data-first="1" data-img="<?= htmlspecialchars($product['img']) ?>" data-color="<?= $colors[0] ?>" style="background-color: <?= $colors[1] ?>;"></button>
                    <button type="button" class="color-dot red"  data-img="<?= htmlspecialchars($product['img3'] ?: $product['img2'] ?: $product['img']) ?>" data-color="<?= $colors[2] ?>" style="background-color: <?= $colors[3] ?>;"></button>
                    </div>
                    
                    <?php endif; ?>

                    <label>Quantity * </label>
                    <div class="qty-box">
                        <p>-</p>
                        <span>1</span>
                        <p>+</p>
                    </div>
                    <form action="/cart/add" method="POST">
                        <?= Csrf::field() ?>
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <input type="hidden" name="qty" id="product-qty-input" value="1">
                        <button type="submit" class="add-btn">Add to Cart</button>
                    </form>
                    <p><?= htmlspecialchars($product['description'] ?? '') ?></p>
                    <details>
                        <summary>Product Info</summary>

                    </details>

                    <details>
                        <summary>Return & Refund Policy</summary>
                        <p>Our return policy allows you to return items within 30 days of purchase for a full
                            refund.</p>
                    </details>

                    <details>
                        <summary>Shipping Info</summary>
                        <p>Free shipping on orders over $50. Standard shipping takes 5-7 business days.</p>
                    </details>
                </div>
            </div>
        </div>
    </section>
    <section class="best-sellers">
        <div class="row">
            <div class="col">
                <div class="wrapper">
                    <h2>Best sellers</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="wrapper">
                    <div class="slider-container">
                        <button class="slider-prev">&lt;&lt;</button>
                        <div class="products-grid slider-track">
                            <?php foreach ($bestsellers as $items): ?>
                                <div class="product-grid">
                                    <a href="/product?id=<?= $items['id'] ?>">
                                        <picture class="card-img">
                                            <?php if ($items['is_new']): ?>
                                                <span class="badge">New Arrival</span>
                                            <?php endif; ?>
                                            <img src="<?= htmlspecialchars($items['img']) ?>"
                                                alt="<?= htmlspecialchars($items['title']) ?>">
                                            <?php if (!empty($items['img2'])): ?>
                                                <img class="img-hover" src="<?= htmlspecialchars($items['img2']) ?>" alt="">
                                            <?php endif; ?>
                                        </picture>
                                        <h3><?= htmlspecialchars($items['title']) ?></h3>
                                    </a>
                                    <p>$<?= number_format($items['price'], 2) ?>
                                        <?php if (!empty($items['old_price'])): ?>
                                            <del>$<?= number_format($items['old_price'], 2) ?></del>
                                        <?php endif; ?>
                                    </p>
                                    <form action="/cart/add" method="POST">
                                        <?= Csrf::field() ?>
                                        <input type="hidden" name="product_id" value="<?= $items['id'] ?>">
                                        <input type="hidden" name="qty" value="1">
                                        <button type="submit">Add to Cart</button>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button class="slider-next">&gt;&gt;</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="slider-dots">
            <span class="active"></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
        </div>
    </section>
</main>