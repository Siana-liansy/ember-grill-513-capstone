<?php
session_start();
require __DIR__ . '/../includes/helpers.php';
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../models/SupportModel.php';
require __DIR__ . '/Mailer.php';

$fields = ['name' => trim($_POST['name'] ?? ''), 'email' => trim($_POST['email'] ?? ''),
           'subject' => trim($_POST['subject'] ?? ''), 'message' => trim($_POST['message'] ?? '')];

$errors = [];
if ($fields['name'] === '') { $errors[] = 'Name is required.'; }
if (!filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) { $errors[] = 'A valid email is required.'; }
if ($fields['subject'] === '' || mb_strlen($fields['subject']) > 80) { $errors[] = 'Subject is required and must be 80 characters or fewer.'; }
if (mb_strlen($fields['message']) < 10) { $errors[] = 'Message must be at least 10 characters.'; }

if ($errors) {
    $_SESSION['support_err'] = implode(' ', $errors);
    $_SESSION['support_old'] = $fields;
    header('Location: index.php');
    exit;
}

(new SupportModel($pdo))->save($fields);

// two addAddress() calls: the customer from the form, then the restaurant admin
$mailer = new Mailer();
$mailer->addAddress($fields['email']);
$mailer->addAddress(MAIL_ADMIN);
$mailer->subject = 'Support request: ' . $fields['subject'];
$mailer->body = "From: {$fields['name']} <{$fields['email']}>\n\n{$fields['message']}";
$sent = $mailer->send();

$_SESSION['support_ok'] = $sent
    ? 'Thank you - your message was emailed to you and to Ember Grill, and saved as a support ticket.'
    : 'Your message was saved as a support ticket, but the email could not be sent right now.';
header('Location: index.php');
exit;
