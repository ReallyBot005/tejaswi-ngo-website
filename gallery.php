<?php
$imagesDir = 'images/gallery/';
$captionsFile = 'captions.json';

$images = glob($imagesDir . '*.{jpg,jpeg,png}', GLOB_BRACE);
$captions = file_exists($captionsFile) ? json_decode(file_get_contents($captionsFile), true) : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Gallery - TEJASWI NGO</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="styles.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f0f4f8;
      margin: 0;
      padding: 0;
    }

    .logo img {
      width: 100px;
      border-radius: 50%;
      border: 3px solid #005a87;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      margin: 20px auto;
      display: block;
    }

    .gallery-container {
      padding: 20px;
      text-align: center;
    }

    .gallery-container h1 {
      margin-bottom: 20px;
    }

    .gallery-grid {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
    }

    .gallery-item {
      background: white;
      border-radius: 10px;
      padding: 10px;
      max-width: 300px;
      width: 100%;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .gallery-item img {
      max-width: 100%;
      border-radius: 10px;
    }

    .caption {
      margin-top: 10px;
      font-weight: 500;
      color: #333;
    }

    .back-home {
      display: inline-block;
      margin-top: 30px;
      text-decoration: none;
      color: white;
      background: #005a87;
      padding: 10px 20px;
      border-radius: 6px;
      font-weight: 500;
    }

    @media (max-width: 600px) {
      .gallery-grid {
        flex-direction: column;
        align-items: center;
      }
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar">
    <div class="navbar-logo">TEJASWI NGO</div>
    <div class="navbar-toggle" id="mobile-menu">&#9776;</div>
    <ul class="navbar-links" id="navbar-links">
      <li><a href="index.html">Home</a></li>
      <li><a href="gallery.php">Gallery</a></li>
      <li><a href="donate.html">Donate</a></li>
      <li><a href="index.html#volunteer">Volunteer</a></li>
      <li><a href="login.php">Admin</a></li>
    </ul>
  </nav>

  <!-- Logo -->
  <header class="logo">
    <img src="images/logo.jpg" alt="Tejaswi NGO Logo">
  </header>

  <!-- Gallery Section -->
  <div class="gallery-container">
    <h1>Gallery - Our Contributions</h1>
    <div class="gallery-grid">
      <?php foreach ($images as $imagePath): 
        $filename = basename($imagePath);
        $caption = isset($captions[$filename]) ? $captions[$filename] : '';
      ?>
        <div class="gallery-item">
          <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($caption); ?>">
          <p class="caption"><?php echo htmlspecialchars($caption); ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <a href="index.html" class="back-home">← Back to Home</a>
  </div>

  <!-- Hamburger JS -->
  <script>
    const toggle = document.getElementById('mobile-menu');
    const navLinks = document.getElementById('navbar-links');
    toggle.addEventListener('click', () => {
      navLinks.classList.toggle('active');
    });
  </script>
</body>
</html>
