<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

/**
 * Sends an email using PHPMailer.
 *
 * @param string $toRecipient The recipient email address.
 * @param string $subject The subject of the email.
 * @param string $body The HTML body of the email.
 * @param string $altBody The plain text body of the email.
 * @param string $fromEmail The sender's email address.
 * @param string $fromName The sender's name.
 * @return bool True if the email was sent successfully, false otherwise.
 */
function sendEmail($toRecipient, $subject, $body, $altBody) {
    $mail = new PHPMailer(true);
    try {
        //Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.azurecomm.net'; // SMTP host
        $mail->SMTPAuth   = true;
        $mail->Username   = 'slp-acs-westus2-01|87813a9e-7332-4a17-bd08-7ef123839b40|cad99467-eebe-4652-a748-d8db570d8b8d'; // SMTP username
        $mail->Password   = 'WDg8Q~DPZ.4Oj4jIlJTHuc3bdphx7obyIkMMmaAc'; // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;        
        //Recipients
        $mail->setFrom('donotreply@us.medical.canon', 'ASM Admin');
        $mail->addAddress($toRecipient);
        $mail->addReplyTo('donotreply@us.medical.canon', 'Information');


        //Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->AltBody = $altBody;

        // Send the email
        $mail->send();
        return true; // Email sent successfully
    } catch (Exception $e) {
        // Handle error
        echo "Email failed to send. Mailer Error: {$mail->ErrorInfo}";
        return false; // Failed to send email
    }
}
