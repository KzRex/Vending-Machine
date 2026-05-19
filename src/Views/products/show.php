<?php $title = $product['name']; ob_start(); ?>

<div class="auth-page">
    <div class="auth-box">
        <div class="product-icon" style="height: 160px; border-radius: var(--radius) var(--radius) 0 0;">
            <?= match(strtolower($product['name'])) {
                'coke', 'pepsi' => '🥤',
                'water' => '💧',
                default => '🛍️'
            } ?>
        </div>
        <div class="auth-body">
            <div class="text-center mb-3">
                <h2 style="margin-bottom: 4px;"><?= htmlspecialchars($product['name']) ?></h2>
                <div class="product-price" style="font-size: 1.8rem; margin-bottom: 8px;">$<?= number_format($product['price'], 2) ?></div>
                
                <?php if ($product['quantity_available'] > 10): ?>
                    <span class="product-stock ok">✅ <?= $product['quantity_available'] ?> in stock</span>
                <?php elseif ($product['quantity_available'] > 0): ?>
                    <span class="product-stock low">⚠️ Only <?= $product['quantity_available'] ?> left</span>
                <?php else: ?>
                    <span class="product-stock out">❌ Out of stock</span>
                <?php endif; ?>
            </div>

            <div class="summary-box mb-4">
                <div class="summary-row"><span>ID:</span><span>#<?= $product['id'] ?></span></div>
                <div class="summary-row"><span>Added:</span><span><?= date('M j, Y', strtotime($product['created_at'])) ?></span></div>
            </div>

            <div class="d-grid gap-2">
                <a href="/products" class="btn btn-outline-secondary btn-lg">← Back to Products</a>
                <?php if (isset($user) && $user && $product['quantity_available'] > 0): ?>
                <a href="/products/<?= $product['id'] ?>/purchase" class="btn btn-success btn-lg">🛒 Purchase</a>
                <?php endif; ?>
                <?php if (isset($user) && $user && $user['role'] === 'admin'): ?>
                <a href="/products/<?= $product['id'] ?>/edit" class="btn btn-primary btn-lg">✏️ Edit</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/main.php'; ?>
