<?php
$to = "jhonel.batac@cobankiat.com.ph";
$subject = "Test Email from XAMPP";
$message = "This is a test email sent from localhost using Gmail SMTP.";
$headers = "From: jhnlbtc@gmail.com";

if(mail($to, $subject, $message, $headers)) {
    echo "Mail sent successfully!";
} else {
    echo "Mail failed.";
}
?>


