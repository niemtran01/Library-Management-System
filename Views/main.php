<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bootstrap demo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../public/css/main.css">
</head>

<body>

  <nav class="navbar navbar-expand-lg library-navbar">
    <div class="container-fluid library-navbar-inner">
      <a class="library-brand" href="/" aria-label="Warm Orange Library home">
        <span class="library-brand-icon"><i class="fa-solid fa-book-open-reader" aria-hidden="true"></i></span>
        <span>Warm Orange Library</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav library-menu">
          <li class="nav-item"><a class="nav-link" href="/catalog">Browse Books</a></li>
          <li class="nav-item"><a class="nav-link" href="/loans">Borrowed Books</a></li>
          <li class="nav-item"><a class="nav-link" href="/profile">My Profile</a></li>
        </ul>

        <div class="library-account">
          <?php if (isset($_SESSION['user_name'])): ?>
            <span class="library-user-name"><?php echo htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8'); ?></span>
            <a href="./logout.php" class="btn-signin"><i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i> Log Out</a>
          <?php else: ?>
            <a href="./login.php" class="btn-signin">Sign In</a>
            <a href="./register.php" class="btn-signup">Sign Up</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </nav>

  <div class="container">
    {{content}}
  </div>

  <footer>
    <div class="footer">
        <div>
            <!-- <img src="/img/Logo.png" alt="Logo" class="logo-footer"> -->

            <p class="title">Your community connector for learning, discovery, and innovation. Bridging knowledge and technology since 2026, now reimagined for the digital age.</p>
            <div class="icon">
                <i class="fa-brands fa-instagram"></i>
                <i class="fa-brands fa-facebook"></i>
                <i class="fa-brands fa-twitter"></i>
            </div>
        </div>
        <div>
            <div>
                <h3>Quick link</h3>
                <p>Home</p>
                <p>Catelog</p>
                <p>Loans</p>
                <p>Contact</p>
            </div>
        </div>
        <div>
            <div>
                <h3>Visit Us</h3>
                <p class="fontsize">123 Main Street Downtown, NY 10001</p>
                <p class="fontsize">0346487687</p>
                <p class="fontsize">vanlinh@gmail.com</p>
            </div>
        </div>
        <div>
            <div>
                <h3>Members</h3>
                <p>Ho Van Linh</p>
                <p>Tran Thi Niem</p>
                <p>Ho Thi Thoan</p>
            </div>
        </div>    
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>