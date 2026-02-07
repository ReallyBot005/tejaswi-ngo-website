session_start();
$_SESSION['message'] = "You have been logged out.";
session_destroy();
header("Location: login.php");
exit();
