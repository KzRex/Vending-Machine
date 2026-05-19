<?php $title = 'Search'; ob_start(); ?>

<div class="page-header">
    <h2>🔍 Search Products</h2>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="/products/search" method="GET">
            <div class="d-flex gap-2">
                <input type="text" class="form-control" name="q" placeholder="What are you looking for?" value="<?= htmlspecialchars($query ?? '') ?>" style="flex:1">
                <button type="submit" class="btn btn-primary">Search</button>
            </div>
        </form>
    </div>
</div>

<?php if (!empty($query)): ?>
    <?php if (empty($products)): ?>
    <div class="empty-state">
        <div class="empty-state-icon">🔍</div>
        <h4>No results</h4>
        <p>No products found for "<?= htmlspecialchars($query) ?>"</p>
        <a href="/products" class="btn btn-primary mt-2">Browse All</a>
    </div>
    <?php else: ?>
    <p class="text-muted mb-3"><?= count($products) ?> result(s) for "<?= htmlspecialchars($query) ?>"</p>
    <div class="products-grid">
        <?php foreach ($products as $p): ?>
        <div class="product-card">
            <div class="product-icon">
                <?= match(strtolower($p['name'])) {
                    'coke', 'pepsi' => '🥤',
                    'water' => '💧',
                    default => '🛍️'
                } ?>
            </div>
            <div class="product-info">
                <div class="product-name"><?= htmlspecialchars($p['name']) ?></div>
                <div class="product-price">$<?= number_format($p['price'], 2) ?></div>
                <span class="product-stock <?= $p['quantity_available'] > 0 ? 'ok' : 'out' ?>">
                    <?= $p['quantity_available'] > 0 ? '✅ '.$p['quantity_available'].' in stock' : '❌ Out of stock' ?>
                </span>
                <div class="product-actions">
                    <a href="/products/<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary">Details</a>
                    <?php if (isset($user) && $user && $p['quantity_available'] > 0): ?>
                    <a href="/products/<?= $p['id'] ?>/purchase" class="btn btn-sm btn-success">Buy</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
<?php else: ?>
<div class="empty-state">
    <div class="empty-state-icon">🔎</div>
    <h4>Search for products</h4>
    <p>Enter a keyword above</p>
</div>
<?php endif; ?>

<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/main.php'; ?>
