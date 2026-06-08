<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ever After Events</title>
    <link rel="stylesheet" href="services.css">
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
    <section id="packages" class="container my-5">
        <h2 class="text-center mb-4">Our Package Options</h2>
        <p class="text-center">Choose the perfect package for your event. We offer options for all budgets and needs.</p>
        
        <div class="row">
        
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h4 class="card-title">Basic Package</h4>
                        <p class="card-text">Includes consultation and vendor recommendations. Ideal for those who need minimal assistance.</p>
                        <h5>$499</h5>
                        <a href="contact.html" class="btn">Get Details</a>
                    </div>
                </div>
            </div>

         
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h4 class="card-title">Standard Package</h4>
                        <p class="card-text">Full event planning, vendor coordination, and on-the-day assistance.</p>
                        <h5>$1,299</h5>
                        <a href="contact.html" class="btn">Get Details</a>
                    </div>
                </div>
            </div>

        
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h4 class="card-title">Premium Package</h4>
                        <p class="card-text">A complete stress-free experience! We handle everything from venue selection to execution.</p>
                        <h5>$2,499</h5>
                        <a href="contact.html" class="btn">Get Details</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <p>Looking for a customized package? <a href="contact.html">Contact us</a> and we'll tailor something just for you!</p>
        </div>
    </section>


    <section id="contact" class="container my-5">
        <h2 class="text-center mb-4">Get in Touch</h2>
        <p class="text-center">Have questions? Fill out the form below, and we'll get back to you as soon as possible.</p>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <form action="send_message.php" method="POST">

                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="name" placeholder="Your Name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" placeholder="Your Email" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" rows="4" placeholder="Your Message" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Send Message</button>
                </form>
            </div>
        </div>
    </section>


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

