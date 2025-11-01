<!-- <?php session_start(); ?> -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hospital Management System</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="#">HMS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="register.php">Patient Register</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Slider -->
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="assets/images/hero1.jpg" class="d-block w-100" alt="Hospital Image 1">
      <div class="carousel-caption d-none d-md-block">
        <h2>Welcome to HMS</h2>
        <p>Providing quality healthcare services.</p>
        <a href="register.php" class="btn btn-success">Register Now</a>
      </div>
    </div>
    <div class="carousel-item">
      <img src="assets/images/hero2.jpg" class="d-block w-100" alt="Hospital Image 2">
      <div class="carousel-caption d-none d-md-block">
        <h2>Expert Doctors</h2>
        <p>Experienced and dedicated medical staff.</p>
        <a href="login.php" class="btn btn-primary">Login</a>
      </div>
    </div>
    <div class="carousel-item">
      <img src="assets/images/hero3.jpg" class="d-block w-100" alt="Hospital Image 3">
      <div class="carousel-caption d-none d-md-block">
        <h2>24/7 Emergency</h2>
        <p>We care for you anytime, anywhere.</p>
        <a href="#contact" class="btn btn-warning">Contact Us</a>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- About Section -->
<section id="about" class="py-5">
  <div class="container">
    <h2 class="text-center mb-4">About Us</h2>
    <p class="text-center">Our hospital provides world-class healthcare services with experienced doctors and modern facilities. We ensure a caring and safe environment for all patients.</p>
  </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4">Contact Us</h2>
    <div class="row justify-content-center">
      <div class="col-md-6">
        <form>
          <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" placeholder="Your Name">
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" placeholder="Your Email">
          </div>
          <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea class="form-control" id="message" rows="4" placeholder="Your Message"></textarea>
          </div>
          <button type="submit" class="btn btn-primary w-100">Send Message</button>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="bg-primary text-white py-4">
  <div class="container text-center">
    <p>&copy; 2025 Hospital Management System. All Rights Reserved.</p>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>