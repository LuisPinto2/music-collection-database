<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="assets/css/main.css">
</head>
<body style="display: flex; justify-content: center; align-items: flex-start; padding-top: 8vh; min-height: 90vh; margin: 0 auto;">

    <div class="form-card" style="width: 100%; max-width: 400px;">
        <h1 style="margin-top: 0; margin-bottom: 8px;">Music Collection</h1>
        <p id="auth-subtitle" style="color: var(--text-secondary); margin-top: 0; margin-bottom: 20px; font-size: 0.9rem;">
            <?= $activeTab === 'register' ? 'Create an account to manage your catalog' : 'Sign in to manage your catalog' ?>
        </p>

        <!-- Mode Switcher -->
        <div style="display: flex; gap: 8px; margin-bottom: 20px;">
            <button type="button" id="tab-login" class="btn <?= $activeTab === 'login' ? 'btn-primary' : '' ?>" style="flex: 1; padding: 10px 18px; font-size: 0.95rem;" onclick="switchAuthTab('login')">
                Sign In
            </button>
            <button type="button" id="tab-register" class="btn <?= $activeTab === 'register' ? 'btn-primary' : '' ?>" style="flex: 1; padding: 10px 18px; font-size: 0.95rem;" onclick="switchAuthTab('register')">
                Register
            </button>
        </div>

        <?php $currentError = $activeTab === 'register' ? $registerError : $loginError; ?>
        <?php if ($currentError): ?>
            <div id="auth-error" style="background-color: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.4); color: #fca5a5; padding: 10px 12px; border-radius: 6px; margin-bottom: 18px; font-size: 0.88rem;">
                <?= htmlspecialchars($currentError) ?>
            </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form id="form-login" action="actions/login.php" method="POST" style="display: <?= $activeTab === 'login' ? 'block' : 'none' ?>;">
            <div class="form-group">
                <label for="identifier">Email or Username</label>
                <input type="text" id="identifier" name="identifier" required>
            </div>

            <div class="form-group">
                <label for="login_password">Password</label>
                <input type="password" id="login_password" name="password" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 6px;">Sign In</button>
        </form>

        <!-- Register Form -->
        <form id="form-register" action="actions/register.php" method="POST" style="display: <?= $activeTab === 'register' ? 'block' : 'none' ?>;">
            <div class="form-group">
                <label for="reg_username">Username</label>
                <input type="text" id="reg_username" name="username" maxlength="30" required>
            </div>

            <div class="form-group">
                <label for="reg_email">Email</label>
                <input type="email" id="reg_email" name="email" maxlength="50" required>
            </div>

            <div class="form-group">
                <label for="reg_birthdate">Birthdate</label>
                <input type="date" id="reg_birthdate" name="birthdate" max="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="form-group">
                <label for="reg_password">Password</label>
                <input type="password" id="reg_password" name="password" minlength="5" required>
            </div>

            <div class="form-group">
                <label for="reg_confirm_password">Confirm Password</label>
                <input type="password" id="reg_confirm_password" name="confirm_password" minlength="5" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 6px;">Create Account</button>
        </form>
    </div>

    <script>
        function switchAuthTab(mode) {
            const isRegister = mode === 'register';
            document.getElementById('form-login').style.display = isRegister ? 'none' : 'block';
            document.getElementById('form-register').style.display = isRegister ? 'block' : 'none';

            document.getElementById('tab-login').classList.toggle('btn-primary', !isRegister);
            document.getElementById('tab-register').classList.toggle('btn-primary', isRegister);

            const errorBox = document.getElementById('auth-error');
            if (errorBox) errorBox.style.display = 'none';

            document.getElementById('auth-subtitle').textContent = isRegister
                ? 'Create an account to manage your catalog'
                : 'Sign in to manage your catalog';
        }
    </script>

</body>
</html>