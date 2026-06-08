<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $mysqli = new mysqli("localhost", "your_user", "your_password", "your_database");

        if ($mysqli->connect_error) {
            die("Connection failed: " . $mysqli->connect_error);
        }

        $stmt = $mysqli->prepare("INSERT INTO users (username, email, phone, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $email, $phone, $hashed_password);

        if ($stmt->execute()) {
            $_SESSION['user'] = ['username' => $username, 'email' => $email];
            header("Location: register.php");
            exit();
        } else {
            $error = "Error registering user: " . $stmt->error;
        }

        $stmt->close();
        $mysqli->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Ever After Events</title>
  <link rel="stylesheet" href="register.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<header>
  <h1 class="site-title">Ever After Events</h1>
  <nav class="navbar custom-navbar">
    <div class="nav-left">
      <div class="logo">
        <img src="logo.jpg" alt="Logo" />
      </div>
    </div>
    <div class="nav-center">
      <a href="index.php">Home</a>
      <a href="us.php">About us</a>
      <a href="gallery.php">Gallery</a>
      <a href="services.php">Services</a>
    </div>
    <div class="nav-right">
      <?php if (isset($_SESSION['user'])): ?>
        <span class="welcome-msg">Welcome, <?php echo htmlspecialchars($_SESSION['user']['username']); ?>!</span>
        <a class="nav-button" href="logout.php">Logout</a>
      <?php else: ?>
        <a class="nav-button" href="signin.php">Sign in</a>
        <a class="nav-button register" href="register.php">Register</a>
      <?php endif; ?>
    </div>
  </nav>
</header>

<main>
  <?php if ($error): ?>
    <div class="alert alert-danger" role="alert">
      <?php echo htmlspecialchars($error); ?>
    </div>
  <?php endif; ?>

  <?php if (!isset($_SESSION['user'])): ?>
    <form class="form" action="register.php" method="POST" onsubmit="return validateForm()">
      <span class="input-span">
        <label class="label" for="username">Username</label>
        <input type="text" id="username" name="username" required />
      </span>
      <span class="input-span">
        <label class="label" for="email">Email</label>
        <input type="email" id="email" name="email" required />
      </span>
      <span class="input-span">
        <label class="label" for="phone">Phone</label>
        <input type="number" id="phone" name="phone" required />
      </span>
      <span class="input-span">
        <label class="label" for="password">Password</label>
        <input type="password" id="password" name="password" required />
      </span>
      <span class="input-span">
        <label class="label" for="confirm-password">Confirm Password</label>
        <input type="password" id="confirm-password" name="confirm_password" required />
      </span>
      <button class="submit" type="submit">Submit</button>
      <span class="span">Already have an account? <a href="signin.php">Sign in</a></span>
    </form>
  <?php else: ?>
    <p>You are logged in as <strong><?php echo htmlspecialchars($_SESSION['user']['username']); ?></strong>.</p>
  <?php endif; ?>
</main>

<footer>
  <p>&copy; 2025 Ever After Events</p>
  <div class="social-icons">
    <a href="#" target="_blank"><i class="fa-brands fa-facebook"></i></a>
    <a href="#" target="_blank"><i class="fa-brands fa-instagram"></i></a>
    <a href="#" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
  </div>
</footer>
<script src="script.js"></script>
</body>
</html>
