<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Vending Machine') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="/"><span>🥤</span> Vending Machine</a>
            
            <button class="mobile-toggle" onclick="document.getElementById('navMenu').classList.toggle('show')">☰</button>
            
            <div class="navbar-menu" id="navMenu">
                <div class="navbar-right">
                    <?php if (isset($user) && $user): ?>
                    <form class="search-box" action="/products/search" method="GET">
                        <input type="search" name="q" placeholder="Search..." value="<?= htmlspecialchars($query ?? '') ?>">
                        <button class="btn btn-sm btn-primary" type="submit">Go</button>
                    </form>
                    
                    <div class="user-menu" onclick="document.getElementById('drop').classList.toggle('show')">
                        👤 <?= htmlspecialchars($user['username']) ?>
                        <span class="badge <?= $user['role'] === 'admin' ? 'admin' : 'user' ?>"><?= strtoupper($user['role']) ?></span>
                        <div class="dropdown" id="drop">
                            <a href="/products">📦 Products</a>
                            <?php if ($user['role'] === 'admin'): ?>
                            <a href="/admin">⚙️ Admin</a>
                            <?php endif; ?>
                            <a href="/logout" style="color: var(--danger);">🚪 Logout</a>
                        </div>
                    </div>
                    <?php else: ?>
                    <a class="nav-link" href="/login">🔑 Login</a>
                    <a class="nav-link" href="/register">✨ Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main class="container">
        <?php if (isset($_SESSION['flash'])): ?>
            <?php foreach ($_SESSION['flash'] as $type => $message): ?>
            <div class="alert alert-<?= $type === 'error' ? 'danger' : 'success' ?>">
                <?= $type === 'success' ? '✅' : '❌' ?> <?= htmlspecialchars($message) ?>
            </div>
            <?php endforeach; ?>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>
        
        <?= $content ?? '' ?>
    </main>

    <footer>
        <div class="container">
            <div>
                <h5>🥤 Vending Machine</h5>
                <p>Your refreshment solution</p>
            </div>
            <div>&copy; <?= date('Y') ?> All rights reserved.</div>
        </div>
    </footer>

    <script src="/assets/js/validation.js"></script>
    <script>
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.user-menu')) {
            document.getElementById('drop')?.classList.remove('show');
        }
    });
    </script>
</body>
</html>
