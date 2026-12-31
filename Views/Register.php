<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="../public/css/register.css">

<div class="register-card">
    <h1>
    <span class="register-icon">
        <i class="bi bi-book"></i>
    </span>
    Member Registration
</h1>
    <form action="/register" method="post">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="fullName" class="form-control" placeholder="ho van linh" required>
        </div>
        <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" name="phone" class="form-control" placeholder="0901 234 567" required>
        </div>
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="ho.linnh@email.vn" required>
        </div>
        <div class="form-group">
            <label>Contact Address</label>
            <input type="text" name="address" class="form-control" placeholder="Sơn Trà, Đà Nẵng" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="At least 8 characters"
                minlength="8" required>
        </div>
        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="passwordConfirm" class="form-control" placeholder="Re-enter password" required>
        </div>
        <div class="form-group form-check">
            <input type="checkbox" name="agree" class="form-check-input" id="exampleCheck1" required>
            <label class="form-check-label" for="exampleCheck1">I agree to the borrowing and return policies of Warm
                Orange Library</label>
        </div>
        <button type="submit" class="btn btn-primary">Create Member Account</button>
        <p class="mt-3">Already have an account? <a href="./login.php"><i class="bi bi-box-arrow-in-right"></i> Sign in
                now</a></p>
    </form>
</div>