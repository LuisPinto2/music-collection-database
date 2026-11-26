<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="assets/css/main.css">
</head>
<body style="display: flex; justify-content: center; align-items: center; min-height: 85vh; margin: 0 auto;">

    <div class="form-card" style="width: 100%; max-width: 400px;">
        <h1 style="margin-top: 0; margin-bottom: 8px;">Music Collection</h1>
        <p style="color: var(--text-secondary); margin-top: 0; margin-bottom: 24px; font-size: 0.9rem;">
            Sign in to manage your catalog
        </p>

        <?php if ($error): ?>
            <div style="background-color: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.4); color: #fca5a5; padding: 10px 12px; border-radius: 6px; margin-bottom: 18px; font-size: 0.88rem;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="actions/login.php" method="POST">
            <div class="form-group">
                <label for="identifier">Email or Username</label>
                <input type="text" id="identifier" name="identifier">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 6px;">Sign In</button>
        </form>
    </div>

</body>
</html>