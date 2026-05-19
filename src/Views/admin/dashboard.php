<?php $title = 'Dashboard'; ob_start(); ?>

<div class="page-header">
    <div>
        <h2>⚙️ Admin Dashboard</h2>
        <p>Welcome, <?= htmlspecialchars($user['username']) ?></p>
    </div>
</div>

<div class="stats-row">
    <div class="stat-card">
        <div class="stat-icon green">💰</div>
        <div class="stat-info"><h6>Total Sales</h6><h3>$<?= number_format($totalSales, 2) ?></h3></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple">📊</div>
        <div class="stat-info"><h6>Transactions</h6><h3><?= count($recentTransactions) ?></h3></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue">📅</div>
        <div class="stat-info"><h6>Days Tracked</h6><h3><?= count($dailySales) ?></h3></div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-between align-center">
                <span>📋 Recent Transactions</span>
                <a href="/admin/transactions" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentTransactions)): ?>
                <div class="empty-state" style="padding: 2rem;"><p class="text-muted mb-0">No transactions yet</p></div>
                <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Date</th><th>User</th><th>Product</th><th>Qty</th><th>Total</th></tr></thead>
                        <tbody>
                            <?php foreach ($recentTransactions as $t): ?>
                            <tr>
                                <td><?= date('M j, H:i', strtotime($t['transaction_date'])) ?></td>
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
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">⚡ Quick Actions</div>
            <div class="card-body d-grid gap-2">
                <a href="/products/create" class="btn btn-primary">➕ Add Product</a>
                <a href="/products" class="btn btn-outline-secondary">📦 Manage Products</a>
                <a href="/admin/transactions" class="btn btn-outline-secondary">📋 Transactions</a>
                <a href="/admin/users" class="btn btn-outline-secondary">👥 Users</a>
            </div>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/main.php'; ?>
