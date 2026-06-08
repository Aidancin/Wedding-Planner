<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = htmlspecialchars($_POST["nombre"]);
    $comentario = htmlspecialchars($_POST["comentario"]);

    if (!empty($nombre) && !empty($comentario)) {
        $archivo = fopen("reviews.txt", "a");
        fwrite($archivo, "$nombre: $comentario\n");
        fclose($archivo);
    }

    header("Location: " . $_SERVER["PHP_SELF"]);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ever After Events - Reviews</title>
    <link rel="stylesheet" href="review.css">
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

<main>
    <section class="intro">
        <h2>Leave a Review</h2>
        <p>We’d love to hear your thoughts and experiences! Share your review with us and let others know how Ever After Events made your celebration unforgettable.</p>
    </section>

    <section class="review-form">
        <form method="POST" action="">
            <label>Name:</label>
            <input type="text" name="nombre" required>

            <label>Comment:</label>
            <textarea name="comentario" required></textarea>

            <button type="submit">Submit Review</button>
        </form>
    </section>

    <section class="review-list">
        <h3>Client Reviews</h3>
        <?php
        if (file_exists("reviews.txt")) {
            $comentarios = file("reviews.txt");
            foreach ($comentarios as $linea) {
                echo "<div class='review'>" . htmlspecialchars($linea) . "</div>";
            }
        } else {
            echo "<p>No reviews yet.</p>";
        }
        ?>
    </section>
</main>

<footer>
  <p>&copy; 2025 Ever After Events</p>
  <div class="social-icons">
    <a href="#"><i class="fa-brands fa-facebook"></i></a>
    <a href="#"><i class="fa-brands fa-instagram"></i></a>
    <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
