<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

// Read JSON input from Python
$data = file_get_contents("php://stdin");
$json_data = json_decode($data, true);

// Extract medicine data
$name        = $json_data['name'] ?? "Unknown";
$dosage      = $json_data['dosage'] ?? "N/A";
$intake_time = $json_data['intake_time'] ?? "N/A";
$receivers   = $json_data['receivers'] ?? [];

// Email subject & body
$email_subject = "⏰ Medicine Reminder: $name";

$email_body  = "Dear Ma'am/Sir,<br><br>";
$email_body .= "This is a friendly reminder to take your medicine.<br><br>";
$email_body .= "<b>Medicine:</b> $name<br>";
$email_body .= "<b>Dosage:</b> $dosage<br>";
$email_body .= "<b>Scheduled Time:</b> $intake_time<br>";


$email_body .= "<br>Best Regards,<br>";
$email_body .= "<b>MedSpin Team</b>";

sendEmail($email_subject, $email_body, $receivers);

/**
 * Function to send an email using PHPMailer
 */
function sendEmail($subject, $body, $receivers)
{
  $mail = new PHPMailer(true);
  try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'innovcentralph@gmail.com';
    $mail->Password = 'emymneyjnzpyizsh'; // App Password
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;

    $mail->setFrom('innovcentralph@gmail.com', 'MedSpin Notifications');

    if (empty($receivers)) {
      echo "⚠ No receivers found, aborting.\n";
      return false;
    }

    foreach ($receivers as $email) {
      $mail->addAddress($email);
    }

    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $body;

    $mail->send();
    echo "✅ Email sent successfully to: " . implode(", ", $receivers) . "\n";
    return true;
  } catch (Exception $e) {
    echo "❌ Mailer Error: " . $mail->ErrorInfo . "\n";
    return false;
  }
}
