<?php $title = 'Users'; ob_start(); ?>

<div class="page-header">
    <div><h2>👥 Users</h2><p>All registered users</p></div>
    <a href="/admin" class="btn btn-outline-secondary">← Back</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-wrap">
            <table>
                <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Created</th></tr></thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td><span class="badge secondary">#<?= $u['id'] ?></span></td>
                        <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><span class="badge <?= $u['role'] === 'admin' ? 'danger' : 'primary' ?>"><?= $u['role'] === 'admin' ? '👑 Admin' : '👤 User' ?></span></td>
                        <td><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/main.php'; ?>
