<?php $categories = [1 => 'Plants', 2 => 'Pots', 3 => 'Subscriptions']; ?>
<main class="inner-page container admin-layout">
    <?php require __DIR__ . '/admin_nav.php'; ?>

    <div class="admin-content">
        <h1>Products</h1>

        <details class="admin-card">
            <summary>+ Add New Product</summary>
            <form action="/admin/product/add" method="POST" enctype="multipart/form-data">
                <?= Csrf::field() ?>
                <input type="text" name="title" placeholder="Product Title" required>
                <input type="number" step="0.01" name="price" placeholder="Price ($)" required>
                <select name="category_id">
                    <?php foreach ($categories as $id => $name): ?>
                        <option value="<?= $id ?>"><?= $name ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="file" name="img" accept="image/jpeg,image/png,image/webp" required>
                <textarea name="description" placeholder="Description"></textarea>
                <label><input type="checkbox" name="is_new" value="1"> New Arrival</label>
                <button type="submit" class="dark-btn">Add Product</button>
            </form>
        </details>

        <div class="admin-card">
            <div class="admin-card-head">
                <h2>All Products</h2>
                <span class="sub-text"><?= count($products) ?> products</span>
            </div>

            <div class="product-row product-row-head">
                <span>Product name</span>
                <span>Category</span>
                <span>ID</span>
                <span>Price</span>
                <span>Status</span>
                <span>Action</span>
            </div>

            <?php foreach ($products as $items): ?>
                <div class="product-row">
                    <span class="product-name">
                        <img src="<?= htmlspecialchars($items['img']) ?>" alt="<?= htmlspecialchars($items['title']) ?>">
                        <?= htmlspecialchars($items['title']) ?>
                    </span>
                    <span><?= $categories[$items['category_id']] ?? '-' ?></span>
                    <span>P-<?= (int)$items['id'] ?></span>
                    <span>
                        $<?= number_format($items['price'], 2) ?>
                        <?php if (!empty($items['old_price'])): ?>
                            <del>$<?= number_format($items['old_price'], 2) ?></del>
                        <?php endif; ?>
                    </span>
                    <span>
                        <?php if (!empty($items['is_new'])): ?><em class="status new">New</em><?php endif; ?>
                        <?php if (!empty($items['old_price']) && $items['old_price'] > $items['price']): ?><em class="status sale">Sale</em><?php endif; ?>
                    </span>
                    <span class="product-actions">
                        <a href="/admin/product/edit?id=<?= (int)$items['id'] ?>" class="btn">Edit</a>
                        <form action="/admin/product/delete" method="POST" onsubmit="return confirm('Удалить товар?')">
                            <?= Csrf::field() ?>
                            <input type="hidden" name="id" value="<?= (int)$items['id'] ?>">
                            <button type="submit" class="btn-secondary">Delete</button>
                        </form>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>