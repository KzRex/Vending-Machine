<?php $title = 'Login'; ob_start(); ?>

<div class="auth-page">
    <div class="auth-box">
        <div class="auth-header">
            <h2>🥤 Welcome Back</h2>
            <p>Sign in to continue</p>
        </div>
        <div class="auth-body">
            <?php if (isset($errors['general'])): ?>
            <div class="alert alert-danger">❌ <?= htmlspecialchars($errors['general'][0]) ?></div>
            <?php endif; ?>

            <form action="/login" method="POST">
                <div class="form-group">
                    <label class="form-label" for="username">👤 Username</label>
                    <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($old['username'] ?? '') ?>" placeholder="Enter username" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">🔒 Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">🚀 Sign In</button>
            </form>

            <div class="auth-divider"><span>Don't have an account?</span></div>
            <a href="/register" class="btn btn-outline-secondary btn-lg w-100">✨ Create Account</a>

            <div class="demo-box">
                <p>🔐 Demo Accounts:</p>
                <div class="row">
                    <div class="col-6">
                        <small class="text-muted"><strong>Admin:</strong> admin / admin123</small>
                    </div>
                    <div class="col-6">
                        <small class="text-muted"><strong>User:</strong> user / user123</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/main.php'; ?>
