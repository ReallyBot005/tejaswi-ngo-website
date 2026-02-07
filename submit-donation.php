<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => $_POST['name'] ?? '',
        'amount' => $_POST['amount'] ?? '',
        'transaction' => $_POST['transaction'] ?? '',
        'date' => date("Y-m-d H:i:s")
    ];

    $file = 'donations.json';
    $existing = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

    $existing[] = $data;

    file_put_contents($file, json_encode($existing, JSON_PRETTY_PRINT));
    echo "<h2>Thank you for your donation!</h2><p>Your details have been recorded.</p>";
    echo "<a href='index.html'>← Back to Home</a>";
} else {
    header("Location: donate.html");
    exit();
}
?>
