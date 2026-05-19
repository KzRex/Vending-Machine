<?php $title = 'Products'; ob_start(); ?>

<div class="page-header">
    <div>
        <h2>📦 Products</h2>
        <p>Browse and purchase items</p>
    </div>
    <?php if (isset($user) && $user && $user['role'] === 'admin'): ?>
    <a href="/products/create" class="btn btn-primary">➕ Add Product</a>
    <?php endif; ?>
</div>

<?php if (empty($products)): ?>
<div class="empty-state">
    <div class="empty-state-icon">📭</div>
    <h4>No products available</h4>
    <p>Check back later for new items</p>
</div>
<?php else: ?>

<div class="products-grid">
    <?php foreach ($products as $p): ?>
    <div class="product-card">
        <div class="product-icon">
            <?= match(strtolower($p['name'])) {
                'coke', 'pepsi' => '🥤',
                'water' => '💧',
                'chips' => '🍟',
                'candy' => '🍬',
                default => '🛍️'
            } ?>
        </div>
        <div class="product-info">
            <div class="product-name"><?= htmlspecialchars($p['name']) ?></div>
            <div class="product-price">$<?= number_format($p['price'], 2) ?></div>
            
            <?php if ($p['quantity_available'] > 10): ?>
                <span class="product-stock ok">✅ <?= $p['quantity_available'] ?> in stock</span>
            <?php elseif ($p['quantity_available'] > 0): ?>
                <span class="product-stock low">⚠️ <?= $p['quantity_available'] ?> left</span>
            <?php else: ?>
                <span class="product-stock out">❌ Out of stock</span>
            <?php endif; ?>
            
            <div class="product-actions">
                <a href="/products/<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary">Details</a>
                <?php if (isset($user) && $user && $p['quantity_available'] > 0): ?>
                <a href="/products/<?= $p['id'] ?>/purchase" class="btn btn-sm btn-success">Buy</a>
                <?php endif; ?>
                <?php if (isset($user) && $user && $user['role'] === 'admin'): ?>
                <a href="/products/<?= $p['id'] ?>/edit" class="btn btn-sm btn-outline-secondary">Edit</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php if ($totalPages > 1): ?>
<div class="pagination">
    <?php if ($currentPage > 1): ?>
    <a class="page-link" href="?page=<?= $currentPage - 1 ?>">←</a>
    <?php endif; ?>
    
    <?php for ($i = max(1, $currentPage - 2); $i <= min($totalPages, $currentPage + 2); $i++): ?>
    <a class="page-link <?= $i === $currentPage ? 'active' : '' ?>" href="?page=<?= $i ?>"><?= $i ?></a>
    <?php endfor; ?>
    
    <?php if ($currentPage < $totalPages): ?>
    <a class="page-link" href="?page=<?= $currentPage + 1 ?>">→</a>
    <?php endif; ?>
</div>
<p class="text-center text-muted mt-3" style="font-size: 0.85rem;">
    Showing <?= (($currentPage - 1) * $perPage) + 1 ?>-<?= min($currentPage * $perPage, $totalProducts) ?> of <?= $totalProducts ?>
</p>
<?php endif; ?>

<?php endif; ?>

<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/main.php'; ?>
