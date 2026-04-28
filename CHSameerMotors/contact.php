<?php
// contact.php — Form Handler for CH Sameer Motors

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = htmlspecialchars(trim($_POST['name'] ?? ''));
    $phone   = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $vehicle = htmlspecialchars(trim($_POST['vehicle'] ?? 'Not specified'));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));

    // Basic validation
    if (empty($name) || empty($phone)) {
        header("Location: index.php?status=error#contact");
        exit;
    }

    // === EMAIL SETUP ===
    // To enable email, configure your mail server and update the address below.
    $to      = "your-email@example.com"; // <-- Replace with your real email
    $subject = "New Enquiry from CH Sameer Motors Website";
    $body    = "New vehicle enquiry received:\n\n";
    $body   .= "Name:    $name\n";
    $body   .= "Phone:   $phone\n";
    $body   .= "Vehicle: $vehicle\n";
    $body   .= "Message: $message\n";
    $headers = "From: noreply@chsameermotors.com\r\n";

    // mail($to, $subject, $body, $headers); // Uncomment when mail is configured

    // Redirect with success
    header("Location: index.php?status=success#contact");
    exit;
}

// If accessed directly (not POST), redirect home
header("Location: index.php");
exit;
?>
