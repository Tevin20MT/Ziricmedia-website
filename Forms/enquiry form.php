<?php
// Ziric Media enquiry form handler
$to = 'Info@ziricmedia.co.za';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !empty($_POST['website'])) { header('Location: ../Enquiry.html'); exit; }
function clean($v) { return trim(str_replace(["\r", "\n"], ' ', strip_tags($v ?? ''))); }
$name = clean($_POST['name'] ?? '');
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$phone = clean($_POST['phone'] ?? '');
$service = clean($_POST['service'] ?? '');
$message = trim(strip_tags($_POST['message'] ?? ''));
if ($name === '' || !$email || $message === '') { header('Location: ../Enquiry.html?error=1'); exit; }
$subject = 'Website enquiry from ' . $name;
$body = "Name: $name\nEmail: $email\nPhone: $phone\nService: $service\n\nMessage:\n$message\n";
$headers = "From: Ziric Media Website <no-reply@ziricmedia.co.za>\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8";
$ok = mail($to, $subject, $body, $headers);
header('Location: ../Enquiry.html?' . ($ok ? 'sent=1' : 'error=1'));
exit;
