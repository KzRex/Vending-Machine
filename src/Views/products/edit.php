<?php $title = 'Edit Product'; ob_start(); ?>

<div class="auth-page">
    <div class="auth-box">
        <div class="auth-header" style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);">
            <h2>✏️ Edit Product</h2>
            <p>Update product details</p>
        </div>
        <div class="auth-body">
            <form action="/products/<?= $product['id'] ?>" method="POST" id="productForm">
                <div class="form-group">
                    <label class="form-label" for="name">📦 Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($old['name'] ?? $product['name']) ?>" data-validate="required" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="price">💰 Price</label>
                    <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="number" step="0.01" min="0.01" class="form-control" id="price" name="price" value="<?= htmlspecialchars($old['price'] ?? $product['price']) ?>" data-validate="required,positive" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="quantity_available">📊 Stock</label>
                    <input type="number" min="0" class="form-control" id="quantity_available" name="quantity_available" value="<?= htmlspecialchars($old['quantity_available'] ?? $product['quantity_available']) ?>" data-validate="required,nonnegative" required>
                </div>
                <div class="d-flex gap-2">
                    <a href="/products" class="btn btn-outline-secondary btn-lg" style="flex:1">← Cancel</a>
                    <button type="submit" class="btn btn-primary btn-lg" style="flex:1">✅ Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/main.php'; ?>
