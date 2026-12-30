<?php

if (!isset($errors, $success, $csrfToken, $form, $agreePolicy, $publicBaseUrl)) {
    $scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $projectUrl = preg_replace('~/Views$~', '', $scriptDirectory);
    header('Location: ' . rtrim((string) $projectUrl, '/') . '/public/register.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng ký thành viên | Warm Orange Library</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= htmlspecialchars($publicBaseUrl . 'css/register.css', ENT_QUOTES, 'UTF-8') ?>">
</head>
<body>
    <main class="registration-card">
        <header class="card-header">
            <div class="brand-icon" aria-hidden="true">
                <i class="bi bi-book-half"></i>
            </div>
            <div class="heading">
                <h1>Member Registration</h1>
                <p class="subtitle">Fill in your personal details to activate your library account.</p>
            </div>
            <a class="sign-in-link" href="Login.php">
                <span aria-hidden="true">←</span> Sign In
            </a>
        </header>

        <?php if ($errors): ?>
            <div class="notice error" role="alert">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php elseif ($success): ?>
            <p class="notice success" role="status">Tạo tài khoản thành công! Bạn có thể đăng nhập bằng email vừa đăng ký.</p>
        <?php endif; ?>

        <form class="registration-form" method="post" action="">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="form-grid">
                <div class="field">
                    <label for="full_name">Full Name</label>
                    <input id="full_name" name="full_name" type="text" maxlength="100" autocomplete="name" placeholder="e.g. Le Hoang Nam" value="<?= htmlspecialchars($form['full_name'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="field">
                    <label for="phone">Phone Number</label>
                    <input id="phone" name="phone" type="tel" maxlength="20" autocomplete="tel" placeholder="0901 234 567" value="<?= htmlspecialchars($form['phone'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="field full-width">
                    <label for="email">Email Address</label>
                    <input id="email" name="email" type="email" maxlength="100" autocomplete="email" placeholder="nam.le@email.vn" value="<?= htmlspecialchars($form['email'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="field full-width">
                    <label for="address">Contact Address</label>
                    <input id="address" name="address" type="text" maxlength="255" autocomplete="street-address" placeholder="Sơn Trà, Đà Nẵng" value="<?= htmlspecialchars($form['address'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password" placeholder="At least 8 characters" required>
                </div>
                <div class="field">
                    <label for="confirm_password">Confirm Password</label>
                    <input id="confirm_password" name="confirm_password" type="password" minlength="8" maxlength="72" autocomplete="new-password" placeholder="Re-enter password" required>
                </div>
            </div>

            <label class="policy" for="agree_policy">
                <input id="agree_policy" name="agree_policy" type="checkbox" value="1" <?= $agreePolicy ? 'checked' : '' ?> required>
                <span>I agree to the borrowing and return policies of Warm Orange Library</span>
            </label>

            <button class="submit-button" type="submit">Create Member Account</button>
        </form>

        <p class="footer">Already have an account? <a href="Login.php">Sign in now</a></p>
    </main>
</body>
</html>
