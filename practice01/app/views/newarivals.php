<main class="inner-page">
    <section class="products">
        <div class="row">
            <div class="col">
                <div class="wrapper">
                    <div class="container">
                        <div class="shop-layout flex gap-40">
                            <aside class="sidebar">
                                <h3>Browse by</h3>
                                <hr>
                                <nav>
                                    <ul>
                                        <li><a href="/allproducts">All Products</a></li>
                                        <li><a href="/newarivals" class="active">New Arrivals</a></li>
                                        <li><a href="/plants">Plants</a></li>
                                        <li><a href="/pots">Pots</a></li>
                                        <li><a href="/sale">Sale</a></li>
                                        <li><a href="/subscriptions">Subscriptions</a></li>
                                    </ul>
                                </nav>

                                <div class="filter-block">
                                    <h3>Filter by</h3>

                                    <details class="filter-group" open>
                                        <summary>Price</summary>
                                        <div class="filter-body">
                                            <input type="range" id="price-filter" min="10" max="120" value="120">
                                            <div class="price-labels">
                                                <span>$10</span>
                                                <span id="price-val">$120</span>
                                            </div>
                                        </div>
                                    </details>

                                    <details class="filter-group">
                                        <summary>Color</summary>
                                        <div class="filter-body filter-colors">
                                            <button type="button" class="filter-color" data-color="green"
                                                style="background: green;"></button>
                                            <button type="button" class="filter-color" data-color="black"
                                                style="background: #1C1C1C;"></button>
                                            <button type="button" class="filter-color" data-color="brown"
                                                style="background: brown;"></button>
                                            <button type="button" class="filter-color" data-color="bronze"
                                                style="background: #8B6548;"></button>
                                            <button type="button" class="filter-color" data-color="grey"
                                                style="background: grey;"></button>
                                                <button type="button" class="filter-color" data-color="dark brown"
                                                style="background: #3B2314;"></button>
                                                <button type="button" class="filter-color" data-color="burgundy"
                                                style="background: #722F37;"></button>
                                                <button type="button" class="filter-color" data-color="light blue"
                                                style="background: #8FA8B8;"></button>
                                                <button type="button" class="filter-color" data-color="beige"
                                                style="background: beige;"></button>
                                        </div>
                                    </details>
                                </div>



                            </aside>
                            <div class="shop-content">
                                <picture>
                                    <img src="https://static.wixstatic.com/media/c837a6_b2a2905ff0e84c95b116b341c972c6ca~mv2.jpg/v1/fill/w_1551,h_350,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/c837a6_b2a2905ff0e84c95b116b341c972c6ca~mv2.jpg"
                                        alt="">
                                </picture>
                                <h1>New Arrivals</h1>
                                <div class="flex justify-between">
                                    <p class="products-count"><?= count($products) ?> products</p>
                                    // при выборе пункта из выпадающего списка селект сразу перезагружает страницу с новым параметром ?sort=... в URL.
                                    <select name="sort" onchange="location.href='?sort=' + this.value">
                                        <option value="">Recommended</option>
                                        <option value="newest" <?= ($_GET['sort'] ?? '') === 'newest' ? 'selected' : '' ?>>
                                            Newest</option>
                                        <option value="price_asc" <?= ($_GET['sort'] ?? '') === 'price_asc' ? 'selected' : '' ?>>Price: (Low to High)</option>
                                        <option value="price_desc" <?= ($_GET['sort'] ?? '') === 'price_desc' ? 'selected' : '' ?>>Price: (High to Low)</option>
                                        <option value="name_asc" <?= ($_GET['sort'] ?? '') === 'name_asc' ? 'selected' : '' ?>>Name A-Z</option>
                                        <option value="name_desc" <?= ($_GET['sort'] ?? '') === 'name_desc' ? 'selected' : '' ?>>Name Z-A</option>
                                    </select>
                                </div>
                                <div id="active-filters"></div>
                                <div class="products-grid">
                                    <?php foreach ($products as $items): ?>

                                        <div class="product-grid" data-price="<?= $items['price'] ?>"
                                            data-color="<?= htmlspecialchars($items['color'] ?? 'green') ?>">
                                            <a href="/product?id=<?= $items['id'] ?>">
                                                <picture class="card-img">
                                                    <?php if ($items['is_new']): ?>
                                                        <span class="badge">New Arrival</span>
                                                    <?php endif; ?>
                                                    <img src="<?= htmlspecialchars($items['img']) ?>"
                                                        alt="<?= htmlspecialchars($items['title']) ?>">
                                                    <?php if (!empty($items['img2'])): ?>
                                                        <img class="img-hover" src="<?= htmlspecialchars($items['img2']) ?>"
                                                            alt="">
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
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>