

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $secretKey = "6LeuZmAsAAAAANVoVBoB2bhnQOf4RRCMDklhQjkj";


    $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';


    $verifyResponse = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$recaptchaResponse}");
    $responseData = json_decode($verifyResponse);

    if (!$responseData->success) {
        die("Captcha verification failed. Please go back and try again.");
    }


    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));


    $to = "yourmail@example.com";
    $subject = "New Enquiry from Website";


    $message = "Name: $name\nPhone: $phone\nEmail: $email";


    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";


    if (mail($to, $subject, $message, $headers)) {
        header("Location: thankyou.php");
        exit();
    } else {
        echo "Failed to send email. Please try again.";
    }
} else {

    header("Location: index.php");
    exit();
}
