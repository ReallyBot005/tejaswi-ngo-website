<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
  header('Location: login.php');
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['filename'])) {
  $file = basename($_POST['filename']);
  $filePath = __DIR__ . '/images/gallery/' . $file;
  $captionsFile = __DIR__ . '/captions.json';

  // Delete image file
  if (file_exists($filePath)) {
    unlink($filePath);
  }

  // Remove caption if it exists
  if (file_exists($captionsFile)) {
    $captions = json_decode(file_get_contents($captionsFile), true);
    if (isset($captions[$file])) {
      unset($captions[$file]);
      file_put_contents($captionsFile, json_encode($captions, JSON_PRETTY_PRINT));
    }
  }
}

header('Location: admin-panel.php');
exit();

