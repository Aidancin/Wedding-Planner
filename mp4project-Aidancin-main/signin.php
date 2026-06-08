<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ever After Events</title>
  <link rel="stylesheet" href="signin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<header>
  <h1 class="site-title">Ever After Events</h1>
  <nav class="navbar custom-navbar">
    <div class="nav-left">
      <div class="logo">
        <img src="logo.jpg" alt="Logo">
      </div>
    </div>
    <div class="nav-center">
      <a href="index.php">Home</a>
      <a href="us.php">About us</a>
      <a href="gallery.php">Gallery</a>
      <a href="services.php">Services</a>
    </div>
    <div class="nav-right">
      <a class="nav-button" href="signin.php">Sign in</a>
      <a class="nav-button register" href="register.php">Register</a>
    </div>
  </nav>
</header>

<form class="form">
  <span class="input-span">
    <label for="email" class="label">Email</label>
    <input type="email" name="email" id="email"
  /></span>
  <span class="input-span">
    <label for="password" class="label">Password</label>
    <input type="password" name="password" id="password"
  /></span>
  <span class="span"><a href="#">Forgot password?</a></span>
  <input class="submit" type="submit" value="Log in" />
  <span class="span">Don't have an account? <a href="register.php">Sign up</a></span>
</form>
   <footer>
  <p>&copy; 2025 Ever After Events</p>
  <div class="social-icons">
    <a href="#" target="_blank"><i class="fa-brands fa-facebook"></i></a>
    <a href="#" target="_blank"><i class="fa-brands fa-instagram"></i></a>
    <a href="#" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
  </div>
</footer>
</body>
<html>
