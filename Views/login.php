    <?php
    $errors = $errors ?? [];
    $email = $email ?? '';
    $success = $success ?? '';
    $loginUrl = $loginUrl ?? '../core/index.php?route=login';
    $loginCssUrl = $loginCssUrl ?? '../public/css/login.css';
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sign In | Warm Orange Library</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="<?= htmlspecialchars($loginCssUrl, ENT_QUOTES, 'UTF-8') ?>">
    </head>
    <body>
        <main class="login-page">
            <section class="login-card" aria-labelledby="login-title">
                <header class="brand">
                    <span class="brand-icon" aria-hidden="true">
                        <i class="bi bi-book-half"></i>
                    </span>
                    <div class="brand-copy">
                        <p class="brand-name">Warm Orange Library</p>
                        <p class="brand-subtitle">Library Management System</p>
                    </div>
                </header>

                <nav class="auth-tabs" aria-label="Account options">
                    <span class="auth-tab is-active" aria-current="page">Sign In</span>
                    <span class="auth-tab"><a href="../public/index.php">Create Account</a></span>
                </nav>

                <div class="login-intro">
                    <h1 id="login-title">Sign in to your account</h1>
                    <p>Enter your registered email to continue.</p>
                </div>

                <?php if (!empty($success)): ?>
                    <div class="login-success" role="status">
                        <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="login-errors" role="alert">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form class="login-form" action="<?= htmlspecialchars($loginUrl, ENT_QUOTES, 'UTF-8') ?>" method="post">
                    <div class="form-field">
                        <label for="email">Email address</label>
                        <div class="input-wrap has-icon">
                            <i class="input-icon bi bi-envelope" aria-hidden="true"></i>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                autocomplete="email"
                                placeholder="Enter your email address"
                                value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="password">Password</label>
                        <div class="input-wrap">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="current-password"
                                placeholder="Enter your password"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="remember-option" for="remember">
                            <input id="remember" name="remember" type="checkbox">
                            <span>Keep me signed in</span>
                        </label>
                        <span class="forgot-link">Forgot password?</span>
                    </div>

                    <button class="submit-button" type="submit">Member Sign In</button>
                </form>
            </section>
        </main>
    </body>
    </html>