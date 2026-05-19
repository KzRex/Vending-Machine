<?php $title = 'Register'; ob_start(); ?>

<div class="auth-page">
    <div class="auth-box">
        <div class="auth-header">
            <h2>✨ Create Account</h2>
            <p>Join us today</p>
        </div>
        <div class="auth-body">
            <form action="/register" method="POST" id="registerForm">
                <div class="form-group">
                    <label class="form-label" for="username">👤 Username</label>
                    <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($old['username'] ?? '') ?>" placeholder="Choose username" data-validate="required,min:3" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">📧 Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" placeholder="Your email" data-validate="required,email" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">🔒 Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Min 6 characters" data-validate="required,min:6" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password_confirm">🔒 Confirm</label>
                    <input type="password" class="form-control" id="password_confirm" name="password_confirm" placeholder="Repeat password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">✨ Create Account</button>
            </form>

            <div class="auth-divider"><span>Already registered?</span></div>
            <a href="/login" class="btn btn-outline-secondary btn-lg w-100">🚀 Sign In</a>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/main.php'; ?>
