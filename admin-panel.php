<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
  header('Location: login.php');
  exit();
}

$galleryDir = __DIR__ . '/images/gallery/';
$images = array_diff(scandir($galleryDir), array('.', '..'));

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel - Gallery Manager</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
    }
    h2 {
      color: #005a87;
    }
    a {
      margin-right: 15px;
      text-decoration: none;
      color: #005a87;
      font-weight: bold;
    }
    .gallery {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      margin-top: 30px;
    }
    .image-card {
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 10px;
  text-align: center;
  width: 100%;
  max-width: 250px;
  flex: 1 1 200px;
}

    .image-card img {
      width: 100%;
      height: auto;
      border-radius: 5px;
    }
    .image-card form {
      margin-top: 10px;
    }
    .image-card button {
  background-color: #ff4c4c;
  color: white;
  border: none;
  padding: 6px 12px;
  border-radius: 6px;
  cursor: pointer;
  transition: background-color 0.2s;
}

.image-card button:hover {
  background-color: #d93636;
}

  </style>
</head>
<body>

<h2>Welcome to Admin Panel</h2>
<a href="upload.php">Upload New Image</a>
<a href="logout.php">Logout</a>

<div class="gallery">
  <?php foreach ($images as $img): ?>
    <div class="image-card">
      <img src="images/gallery/<?= htmlspecialchars($img) ?>" alt="Gallery Image" />
      <form method="post" action="delete-image.php" onsubmit="return confirm('Are you sure you want to delete this image?');">
        <input type="hidden" name="filename" value="<?= htmlspecialchars($img) ?>">
        <button type="submit">Delete</button>
      </form>
    </div>
  <?php endforeach; ?>
</div>

</body>
</html>
