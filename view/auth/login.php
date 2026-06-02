<?php
$pageTitle = 'Login';
$hideSearch = true;
$authPage = 'login';
require BASE_PATH . '/view/layout/header.php';
?>

<div class="section page auth-page">
    <div class="wrapper">
        <div class="auth-card">

            <h1 class="auth-title">Welcome back</h1>
            <p class="auth-subtitle">Sign in to manage your personal media library.</p>

            <!-- GLOBAL ERROR (from Exception Handler) -->
            <?php if (!empty($_SESSION['error'])): ?>
                <p class="message auth-message">
                    <?= htmlspecialchars($_SESSION['error']) ?>
                </p>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <!-- VALIDATION ERRORS -->
            <?php if (!empty($_SESSION['errors'])): ?>
                <?php foreach ($_SESSION['errors'] as $field => $messages): ?>
                    <?php foreach ($messages as $msg): ?>
                        <p class="message auth-message">
                            <?= htmlspecialchars($msg) ?>
                        </p>
                    <?php endforeach; ?>
                <?php endforeach; ?>
                <?php unset($_SESSION['errors']); ?>
            <?php endif; ?>

            <form class="auth-form"
                  method="POST"
                  action="<?= BASE_URL ?>/Public/index.php?page=login-submit">

                <!-- EMAIL -->
                <div class="form-group">
                    <label for="email">Email</label>

                    <input type="email"
                           id="email"
                           name="email"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           placeholder="you@example.com">
                </div>

                <!-- PASSWORD -->
                <div class="form-group">
                    <label for="password">Password</label>

                    <input type="password"
                           id="password"
                           name="password"
                           placeholder="Your password">
                </div>

                <button type="submit" class="btn btn-auth-submit">
                    Sign in
                </button>
            </form>

            <p class="auth-switch">
                New here?
                <a href="<?= BASE_URL ?>/Public/index.php?page=register">
                    Create an account
                </a>
            </p>

        </div>
    </div>
</div>

<?php require BASE_PATH . '/view/layout/footer.php'; ?>