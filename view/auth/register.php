<?php
$pageTitle = 'Register';
$hideSearch = true;
$authPage = 'register';
require BASE_PATH . '/view/layout/header.php';
?>

<div class="section page auth-page">
    <div class="wrapper">
        <div class="auth-card">

            <h1 class="auth-title">Create your account</h1>
            <p class="auth-subtitle">Join the library to save and organize your collection.</p>

            <!-- GLOBAL ERROR -->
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
                  action="<?= BASE_URL ?>/Public/index.php?page=register-submit">

                <!-- NAME -->
                <div class="form-group">
                    <label for="name">Username</label>

                    <input type="text"
                           id="name"
                           name="name"
                           value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                           placeholder="Your username">
                </div>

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
                           placeholder="Choose a strong password">
                </div>

                <button type="submit" class="btn btn-auth-submit">
                    Create account
                </button>
            </form>

            <p class="auth-switch">
                Already have an account?
                <a href="<?= BASE_URL ?>/Public/index.php?page=login">
                    Sign in
                </a>
            </p>

        </div>
    </div>
</div>

<?php require BASE_PATH . '/view/layout/footer.php'; ?>