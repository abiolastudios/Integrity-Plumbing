<?php
/**
 * Integrity Plumbing — Email Sender (SMTP via PHPMailer)
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function send_email($to, $subject, $body, $reply_to = '', $attachment = null) {
    if (SMTP_HOST === '') {
        error_log('Integrity Plumbing mail error: SMTP is not configured (see .env.example)');
        return false;
    }

    $mail = new PHPMailer(true);

    try {
        // SMTP settings
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_ENCRYPTION === 'none' ? '' : SMTP_ENCRYPTION;
        $mail->Port       = SMTP_PORT;
        $mail->Timeout    = 10;

        // Sender
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);

        // Reply-To: use customer email if provided, otherwise company email
        if (!empty($reply_to)) {
            $mail->addReplyTo($reply_to);
        } else {
            $mail->addReplyTo(COMPANY_EMAIL);
        }

        // Recipient
        $mail->addAddress($to);

        // Content
        $mail->isHTML(false);
        $mail->CharSet = 'UTF-8';
        $mail->Subject = $subject;
        $mail->Body    = $body;

        if ($attachment) {
            $mail->addAttachment($attachment['path'], $attachment['name']);
        }

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('Integrity Plumbing mail error: ' . $mail->ErrorInfo);
        return false;
    }
}
