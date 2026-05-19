<?php $title = 'Purchase'; ob_start(); ?>

<div class="auth-page">
    <div class="auth-box">
        <div class="product-icon" style="border-radius: var(--radius) var(--radius) 0 0;">
            <?= match(strtolower($product['name'])) {
                'coke', 'pepsi' => '🥤',
                'water' => '💧',
                default => '🛍️'
            } ?>
        </div>
        <div class="auth-body">
            <div class="text-center mb-4">
                <h3 style="margin-bottom: 4px;"><?= htmlspecialchars($product['name']) ?></h3>
                <p class="text-muted mb-0"><?= $product['quantity_available'] ?> available</p>
            </div>

            <?php if (isset($errors['general'])): ?>
            <div class="alert alert-danger">❌ <?= htmlspecialchars($errors['general'][0]) ?></div>
            <?php endif; ?>

            <form action="/products/<?= $product['id'] ?>/purchase" method="POST">
                <div class="form-group">
                    <label class="form-label" for="quantity">Quantity</label>
                    <input type="number" class="form-control" id="quantity" name="quantity" min="1" max="<?= $product['quantity_available'] ?>" value="<?= htmlspecialchars($old['quantity'] ?? 1) ?>" required>
                </div>

                <div class="summary-box">
                    <div class="summary-row"><span>Unit Price:</span><span>$<?= number_format($product['price'], 2) ?></span></div>
                    <div class="summary-row"><span>Quantity:</span><span id="qty">1</span></div>
                    <div class="summary-row total"><span>Total:</span><span id="total">$<?= number_format($product['price'], 2) ?></span></div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <a href="/products" class="btn btn-outline-secondary btn-lg" style="flex:1">← Cancel</a>
                    <button type="submit" class="btn btn-success btn-lg" style="flex:1">✅ Purchase</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const price = <?= $product['price'] ?>;
const qtyInput = document.getElementById('quantity');
qtyInput.oninput = function() {
    const q = parseInt(this.value) || 1;
    document.getElementById('qty').textContent = q;
    document.getElementById('total').textContent = '$' + (price * q).toFixed(2);
};
</script>

<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/main.php'; ?>
