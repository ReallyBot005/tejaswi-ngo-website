<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $to = "tejaswingo1@gmail.com";
    $subject = "🧾 New Donation Submission - TEJASWI NGO";

    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $amount = htmlspecialchars($_POST["amount"]);
    $transaction = htmlspecialchars($_POST["transaction"]);
    $message = htmlspecialchars($_POST["message"]);

    $body = "✨ New donation details submitted:\n\n";
    $body .= "👤 Name: $name\n";
    if (!empty($email)) $body .= "📧 Email: $email\n";
    $body .= "💰 Amount Donated: ₹$amount\n";
    $body .= "🆔 Transaction ID: $transaction\n";
    if (!empty($message)) $body .= "📝 Message: $message\n";
    $body .= "\n⏰ Submitted on: " . date("Y-m-d H:i:s");

    $headers = "From: no-reply@tejaswingo.org";

    if (mail($to, $subject, $body, $headers)) {
        echo "<h2 style='font-family:sans-serif;color:green;text-align:center;margin-top:100px'>✅ Thank you for your donation!<br>Your support means a lot to us.</h2>";
        echo "<p style='text-align:center'><a href='index.html'>← Return to Homepage</a></p>";
    } else {
        echo "<h2 style='font-family:sans-serif;color:red;text-align:center;margin-top:100px'>❌ Failed to send donation data.<br>Please try again later.</h2>";
    }
} else {
    header("Location: donate.html");
    exit();
}
?>
