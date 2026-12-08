<?php
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    if ($password !== $passwordConfirm) {
        $error = 'Those passwords don’t match.';
    } elseif (strlen($password) < 8) {
        $error = 'Choose a password with at least 8 characters.';
    } else {
        try {
            $query = db()->prepare(
                'INSERT INTO users (name, email, phone, password_hash)
                 VALUES (?, ?, ?, ?)'
            );

            $query->execute([
                $name,
                $email,
                $phone,
                password_hash($password, PASSWORD_DEFAULT)
            ]);

            session_regenerate_id(true);
            $_SESSION['user_id'] = db()->lastInsertId();

            header('Location: profile.php');
            exit;
        } catch (PDOException $exception) {
            // Details appear in the Command Prompt running the PHP server.
            error_log('Signup database error: ' . $exception->getMessage());

            if ($exception->getCode() === '23000') {
                $error = 'There’s already an account with that email. Try logging in.';
            } else {
                $error = 'We couldn’t create your account just now.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create an account — Automotive</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth-body">
    <?php include 'includes/header.php'; ?>

    <main class="auth-layout">
        <div
            class="auth-photo"
            style="--auth-image:url('https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=1300&q=85')"
        >
            <span class="eyebrow eyebrow-light">GOOD CARS. GOOD PEOPLE.</span>
            <h1>Thoughtful care<br>starts <em>right here.</em></h1>
        </div>

        <form class="form-card auth-card" method="post">
            <span class="eyebrow">JOIN THE AUTOMOTIVE FAMILY</span>
            <h2>Create your account.</h2>

            <?php if ($error): ?>
                <div class="error"><?= e($error) ?></div>
            <?php endif; ?>

            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

            <label>
                Full name
                <input
                    name="name"
                    required
                    autocomplete="name"
                    placeholder="Alex Morgan"
                    value="<?= e($_POST['name'] ?? '') ?>"
                >
            </label>

            <label>
                Email address
                <input
                    type="email"
                    name="email"
                    required
                    autocomplete="email"
                    placeholder="you@email.com"
                    value="<?= e($_POST['email'] ?? '') ?>"
                >
            </label>

            <label>
                Phone number <span class="optional">optional</span>
                <input
                    type="tel"
                    name="phone"
                    autocomplete="tel"
                    placeholder="+91 98765 43210"
                    value="<?= e($_POST['phone'] ?? '') ?>"
                >
            </label>

            <label>
                Password
                <input
                    type="password"
                    name="password"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    placeholder="At least 8 characters"
                >
            </label>

            <label>
                Confirm password
                <input
                    type="password"
                    name="password_confirm"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    placeholder="Type it again"
                >
            </label>

            <button class="button button-dark full-button" type="submit">
                Create account <span>↗</span>
            </button>

            <p class="form-foot">
                Already with us? <a href="login.php">Log in</a>
            </p>
        </form>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>