<?php
// Simple contact processor: saves submissions to a text file and attempts to send an email.
// Usage: POST name, email, message

function safe($s){
  return htmlspecialchars(trim($s), ENT_QUOTES, 'UTF-8');
}

$name = isset($_POST['name']) ? safe($_POST['name']) : '';
$email = isset($_POST['email']) ? safe($_POST['email']) : '';
$message = isset($_POST['message']) ? safe($_POST['message']) : '';

if(!$name || !$email || !$message){
  header('Location: ../../contact.html?status=error&msg=missing');
  exit;
}

$entry = "----\n" . date('Y-m-d H:i:s') . "\nName: $name\nEmail: $email\nMessage:\n$message\n\n";
$save_file = __DIR__ . '/submissions.txt';

file_put_contents($save_file, $entry, FILE_APPEND | LOCK_EX);

// Attempt to send an email (may not work on local machines without mail configured)
$to = 'webmaster@localhost';
$subject = 'New contact from ' . $name;
$headers = 'From: ' . $email . "\r\n" . 'Reply-To: ' . $email . "\r\n" . 'Content-Type: text/plain; charset=utf-8';
@mail($to, $subject, $entry, $headers);

// Redirect back with success
header('Location: ../../contact.html?status=ok');
exit;
?>
