<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="../public/css/login.css">

<div class="login-card">
    <h1>
        <span class="login-icon">
            <i class="bi bi-book"></i>
        </span>
        Warm Orange Library
    </h1>
    <div class="btn-group btn-block mb-3">
        <a href="./login.php" class="btn btn-primary w-50">Sign In</a>
        <a href="./register.php" class="btn btn-light w-50">Create Account</a>
    </div>
    <h2>Sign in to your account</h2>

    <form action="/login" method="post">
        <div class="form-group">
            <label>Email or Library Card ID</label>
            <input type="text" name="email" class="form-control" placeholder="linh.ho@library.org" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>
        <div class="form-group form-check">
            <input type="checkbox" name="remember" class="form-check-input" id="remember">
            <label class="form-check-label" for="remember">Keep me signed in</label>
            <a href="/forgot-password" class="float-right">Forgot password?</a>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Member Sign In</button>
    </form>
</div>