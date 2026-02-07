<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $targetDir = 'images/gallery/';
    $filename = basename($_FILES['image']['name']);
    $targetFile = $targetDir . $filename;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    $allowedTypes = ['jpg', 'jpeg', 'png'];

    if (in_array($imageFileType, $allowedTypes)) {
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            echo "<p class='success'>✅ Image uploaded successfully.</p>";

            $caption = isset($_POST['caption']) ? $_POST['caption'] : '';
            $captionsFile = 'captions.json';

            $captions = file_exists($captionsFile) ? json_decode(file_get_contents($captionsFile), true) : [];
            $captions[$filename] = $caption;

            file_put_contents($captionsFile, json_encode($captions, JSON_PRETTY_PRINT));
            echo "<p class='success'>✅ Caption saved successfully.</p>";
        } else {
            echo "<p class='error'>❌ Error uploading file.</p>";
        }
    } else {
        echo "<p class='error'>❌ Invalid file type. Only JPG, JPEG, PNG allowed.</p>";
    }

    echo '<br><a href="admin-panel.php">⬅ Back to Admin Panel</a>';
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Image</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            padding: 30px;
            background: #f0f4f8;
        }
        h2 {
            color: #005a87;
            text-align: center;
        }
        form {
            max-width: 400px;
            margin: 30px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        input[type="file"],
        input[type="text"],
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        input[type="submit"] {
            background: #005a87;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }
        input[type="submit"]:hover {
            background: #00416a;
        }
        .success {
            color: green;
            font-weight: bold;
        }
        .error {
            color: red;
            font-weight: bold;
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
    <li><a href="volunteers.html">Volunteer</a></li>
    <li><a href="login.php">Admin</a></li>
  </ul>
</nav>

<h2>Upload New Gallery Image</h2>

<form method="POST" enctype="multipart/form-data">
    <label>Select Image:</label>
    <input type="file" name="image" required><br>
    <label>Enter Caption:</label>
    <input type="text" name="caption" placeholder="e.g., Weekly Food Distribution"><br>
    <input type="submit" value="Upload Image">
</form>

<!-- Hamburger Menu JS -->
<script>
  const toggle = document.getElementById('mobile-menu');
  const navLinks = document.getElementById('navbar-links');

  toggle.addEventListener('click', () => {
    navLinks.classList.toggle('active');
  });
</script>

</body>
</html>
