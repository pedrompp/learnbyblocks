<?php
/* =========================================================================
   CONTACT FORM HANDLER
   Receives the contact form, emails it to you, then sends the visitor back
   to contact.html with a success/error banner.

   >>> EDIT THIS ONE LINE: put the address you want messages delivered to <<<
   ========================================================================= */
$TO = "hello@yourcompany.com";
/* ========================================================================= */

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.html");
    exit;
}

// Spam honeypot — if the hidden "website" field is filled, silently drop it
if (!empty($_POST["website"])) {
    header("Location: contact.html?sent=1"); // pretend success to the bot
    exit;
}

// Collect + trim input
$name    = trim($_POST["name"]    ?? "");
$email   = trim($_POST["email"]   ?? "");
$phone   = trim($_POST["phone"]   ?? "");
$subject = trim($_POST["subject"] ?? "");
$message = trim($_POST["message"] ?? "");

// Basic validation
if ($name === "" || $message === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: contact.html?sent=0");
    exit;
}

// Guard against header injection via the email field
if (preg_match('/[\r\n]/', $email) || preg_match('/[\r\n]/', $name)) {
    header("Location: contact.html?sent=0");
    exit;
}

// Build the email
$mailSubject = "Website contact: " . ($subject !== "" ? $subject : "New message");
$body  = "You have a new message from your website contact form.\n\n";
$body .= "Name:    " . $name . "\n";
$body .= "Email:   " . $email . "\n";
$body .= "Phone:   " . $phone . "\n";
$body .= "Service: " . $subject . "\n\n";
$body .= "Message:\n" . $message . "\n";

$headers  = "From: Website <no-reply@" . ($_SERVER["SERVER_NAME"] ?? "yourcompany.com") . ">\r\n";
$headers .= "Reply-To: " . $name . " <" . $email . ">\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Send
if (mail($TO, $mailSubject, $body, $headers)) {
    header("Location: contact.html?sent=1");
} else {
    header("Location: contact.html?sent=0");
}
exit;
