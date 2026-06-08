<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ever After Events</title>
  <link rel="stylesheet" href="us.css">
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
        <section class="about-section">
            <h2>Welcome to Ever After Events</h2>
            <p>
                Where we transform your most cherished moments into unforgettable experiences. Our passion for event planning, creativity, 
                and attention to detail ensures that every occasion is as magical as you envision.
            </p>
            <p>
                With over 10 years of experience, we specialize in weddings, corporate events, private celebrations, and themed parties. 
                From intimate gatherings to grand affairs, our team is dedicated to crafting seamless, stylish, and stress-free events tailored to your unique vision.
            </p>
        </section>

        <section class="carousel-container">
            <div id="eventCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="event1.jpg" class="d-block w-100" alt="Event 1">
                    </div>
                    <div class="carousel-item">
                        <img src="event2.jpg" class="d-block w-100" alt="Event 2">
                    </div>
                    <div class="carousel-item">
                        <img src="event3.jpg" class="d-block w-100" alt="Event 3">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#eventCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#eventCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
            </div>
        </section>

        <section class="team-section">
            <h2>Meet Our Team</h2>
            <div class="team-container">
                <div class="team-member">
                    <img src="jaden.jpg" alt="Team Member 1">
                    <h3>Jaden Smith</h3>
                    <p>Creative Director</p>
                </div>
                <div class="team-member">
                    <img src="karly.jpg" alt="Team Member 2">
                    <h3>Karly Loaiza</h3>
                    <p>Event Coordinator</p>
                </div>
                <div class="team-member">
                    <img src="tayler.jpg" alt="Team Member 3">
                    <h3>Tyler Gregory</h3>
                    <p>Campaign Coordinator</p>
                </div>
            </div>
        </section>
        
    </main>

    <footer>
        <p>&copy; 2025 Ever After Events. All rights reserved.</p>
        <div class="social-icons">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
