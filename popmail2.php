<?php
$name  = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$recaptcha = $_POST['g-recaptcha-response'] ?? '';

$secretKey = "6LeuZmAsAAAAANVoVBoB2bhnQ0f4RRCMDkIhQjkj";

$response = file_get_contents(
    "https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$recaptcha"
);

$responseData = json_decode($response);

if (!$responseData->success) {
    die("Captcha verification failed. Please try again.");
}

// Mail sending code (adjust as needed)
$to = "info@yourdomain.com";
$subject = "Brochure Download Request";
$message = "Name: $name\nEmail: $email\nPhone: $phone";
$headers = "From: Website <no-reply@yourdomain.com>\r\n";
$headers .= "Reply-To: $email\r\n";

if (!mail($to, $subject, $message, $headers)) {
    die("Mail sending failed.");
}

// Download brochure
$file = "assets/img/IKON BROCHURE (1)_compressed (1).pdf";

if (file_exists($file)) {
    header('Content-Description: File Transfer');
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . basename($file) . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($file));
    flush();
    readfile($file);
    exit;
} else {
    die("Brochure file not found.");
}
