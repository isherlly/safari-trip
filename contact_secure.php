<?php
// Start session and initialize CSRF token
session_start();
include 'security_config.php';

// Generate CSRF token for the form
$csrf_token = generateCSRFToken();
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contact Us - SmartZone Tanzania Safari Trip</title>
  <style>
    body {
      background-image: url('images/safari_background.jpg');
      background-size: cover;
      background-position: center;
      color: white;
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      height: 100vh;
    }
    .container {
      max-width: 800px;
      margin: 0 auto;
      padding: 20px;
      background: rgba(0,0,0,0.5);
      border-radius: 10px;
      position: relative;
      top: 50%;
      transform: translateY(-50%);
    }
    form {
      display: flex;
      flex-direction: column;
    }
    input, textarea {
      margin: 10px 0;
      padding: 10px;
      border: none;
      border-radius: 5px;
    }
    button {
      padding: 10px;
      background: #007bff;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    .nav-buttons {
  position: fixed;
  top: 20px;
  left: 20px;
  z-index: 1000;
  display: flex;
  gap: 10px;
}

.nav-buttons .btn {
  background: white;
  color: black;
  border: 1px solid #000;
  text-decoration: none;
}

.nav-buttons .btn:hover {
  background: #007bff;
  color: white;
  border-color: #007bff;
}
  </style>
</head>
<body>
  <div class="nav-buttons">
    <a href="index.html" class="btn btn-light">⬅ Home</a>
  </div>
  <div class="container">
    <h1>Contact Us</h1>
    <p>Get in touch with SmartZone Tanzania Safari Trip for inquiries, bookings, or more information about our safari adventures.</p>
    <div>
      <h2>Contact Information</h2>
      <p><strong>Email:</strong> info@smartzonetanzania.com</p>
      <p><strong>Phone:</strong> +255 777 130 529</p>
      <p><strong>Address:</strong> kwahani majimba mapya, zanzibar</p>
    </div>
    <h2>Send us a Message</h2>
    <form action="contact_handler.php" method="post">
      <!-- CSRF Token -->
      <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
      
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Your Email" required>
      <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
      <button type="submit">Send Message</button>
    </form>
  </div>
</body>
</html>
