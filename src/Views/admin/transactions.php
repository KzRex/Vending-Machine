<?php $title = 'Transactions'; ob_start(); ?>

<div class="page-header">
    <div><h2>📋 Transactions</h2><p>Complete history</p></div>
    <a href="/admin" class="btn btn-outline-secondary">← Back</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($transactions)): ?>
        <div class="empty-state">
            <div class="empty-state-icon">📭</div>
            <h4>No transactions</h4>
            <p>Purchases will appear here</p>
        </div>
        <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>ID</th><th>Date</th><th>User</th><th>Product</th><th>Qty</th><th>Total</th></tr></thead>
                <tbody>
                    <?php foreach ($transactions as $t): ?>
                    <tr>
                        <td><span class="badge secondary">#<?= $t['id'] ?></span></td>
                        <td><?= date('M j, Y g:i A', strtotime($t['transaction_date'])) ?></td>
                        <td><?= htmlspecialchars($t['username']) ?></td>
                        <td><?= htmlspecialchars($t['product_name']) ?></td>
                        <td><span class="badge info"><?= $t['quantity'] ?></span></td>
                        <td class="text-success fw-bold">$<?= number_format($t['total_price'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/main.php'; ?>
