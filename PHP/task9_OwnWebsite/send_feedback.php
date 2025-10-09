<?php
function sanitize($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

$name = sanitize($_POST['name'] ?? '');
$email = sanitize($_POST['email'] ?? '');
$rating = sanitize($_POST['rating'] ?? '');
$feedback = sanitize($_POST['feedback'] ?? '');
$subscribe = isset($_POST['subscribe']) ? "Yes" : "No";

// use switch to handle rating message
switch ($rating) {
    case "5":
        $rating_msg = "Excellent!";
        break;
    case "4":
        $rating_msg = "Good";
        break;
    case "3":
        $rating_msg = "Average";
        break;
    case "2":
        $rating_msg = "Poor";
        break;
    case "1":
        $rating_msg = "Terrible";
        break;
    default:
        $rating_msg = "Not rated";
}

// Display feedback
echo "<h2>Thank you, $name!</h2>";
echo "<p>Rating: $rating_msg</p>";
echo "<p>Feedback: $feedback</p>";
echo "<p>Subscribe: $subscribe</p>";

// Send email
$to = "shun.oo@vuoksi.fi";
$subject = "Customer Feedback";
$message = "Name: $name\nEmail: $email\nRating: $rating_msg\nFeedback: $feedback\nSubscribe: $subscribe";
$ok = mail($to, $subject, $message);
//$ok = false; // For testing failure scenario

// Attempt to send mail
if ($ok) {
    header("Location: kiitos.php");
} else {
    header("Location: virhe.php");
}
?>
