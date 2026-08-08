<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Destination Email
    $to = "mboyag@maxwellsda.org"; // Change this to your preferred email
    
    // 2. Collect and Sanitize Form Data
    $name    = strip_tags(trim($_POST["name"]));
    $email   = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $phone   = strip_tags(trim($_POST["phone"]));
    $subject_type = strip_tags(trim($_POST["subject"]));
    $message = htmlspecialchars(trim($_POST["message"]));

    // 3. Construct Email Content
    $email_subject = "New Website Inquiry: $subject_type from $name";
    $email_body = "You have received a new message from your website contact form.\n\n".
                  "Full Name: $name\n".
                  "Email: $email\n".
                  "Phone: $phone\n".
                  "Subject: $subject_type\n\n".
                  "Message:\n$message";

    // 4. Email Headers
    $headers = "From: $name <$email>\r\n";
    $headers .= "Reply-To: $email\r\n";

    // 5. Send Email
    if (mail($to, $email_subject, $email_body, $headers)) {
        // Success: Redirect to a success report page
        header("Location: contact.php?status=success");
    } else {
        // Error: Redirect with error status
        header("Location: contact.php?status=error");
    }
} else {
    // Not a POST request
    header("Location: contact.php");
}
?>