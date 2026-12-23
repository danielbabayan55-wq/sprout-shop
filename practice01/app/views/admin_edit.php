<main class="inner-page container">
    <section class="auth-section">
        <div class="wrapper" style="max-width: 520px; margin: 0 auto;">
            <h1>Edit Product</h1>
            <form action="/admin/product/update" method="POST" enctype="multipart/form-data">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">

                <input type="text" name="title" value="<?= htmlspecialchars($product['title']) ?>" placeholder="Product Title" required>
                <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($product['price']) ?>" placeholder="Price ($)" required>
                <input type="number" step="0.01" name="old_price" value="<?= htmlspecialchars($product['old_price'] ?? '') ?>" placeholder="Old Price (optional)">

                <select name="category_id">
                    <option value="1" <?= (int)$product['category_id'] === 1 ? 'selected' : '' ?>>Plants</option>
                    <option value="2" <?= (int)$product['category_id'] === 2 ? 'selected' : '' ?>>Pots</option>
                    <option value="3" <?= (int)$product['category_id'] === 3 ? 'selected' : '' ?>>Subscriptions</option>
                </select>

                <input type="file" name="img" accept="image/jpeg,image/png,image/webp">
                <input type="hidden" name="old_img" value="<?= htmlspecialchars($product['img']) ?>">
                <textarea name="description" placeholder="Description"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>

                <label>
                    <input type="checkbox" name="is_new" value="1" <?= !empty($product['is_new']) ? 'checked' : '' ?>>
                    New Arrival
                </label>

                <label>
                    <input type="checkbox" name="is_bestseller" value="1" <?= !empty($product['is_bestseller']) ? 'checked' : '' ?>>
                    Best Seller
                </label>

                <button type="submit" class="dark-btn">Save Changes</button>
                <a href="/admin" class="btn-secondary" style="text-align: center; display: block; margin-top: 10px;">Cancel</a>
            </form>
        </div>
    </section>
</main>
