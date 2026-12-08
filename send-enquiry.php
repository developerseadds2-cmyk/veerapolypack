<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed.']);
    exit;
}

$formType = trim((string) ($_POST['form_type'] ?? 'contact'));
$name = trim((string) ($_POST['Name'] ?? ''));
$email = trim((string) ($_POST['Email'] ?? ''));
$phone = trim((string) ($_POST['Phone'] ?? ''));
$message = trim((string) ($_POST['Message'] ?? ''));
$productName = trim((string) ($_POST['Product'] ?? ''));

$errors = [];

if ($name === '' || mb_strlen($name) < 2) {
    $errors[] = 'Please enter your name (at least 2 characters).';
}

if ($formType === 'enquiry') {
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($message === '' || mb_strlen($message) < 5) {
        $errors[] = 'Please enter your enquiry message.';
    }
} else {
    $digitsOnly = preg_replace('/\D+/', '', $phone);
    if ($phone === '' || strlen($digitsOnly) < 7) {
        $errors[] = 'Please enter a valid phone number.';
    }
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => implode(' ', $errors)]);
    exit;
}

$smtpHost = 'smtp.zoho.in';
$smtpPort = 465;
$smtpUser = 'komal@punjabit.co.in';
$smtpPass = 'Sachdeva123Punjab';
$fromAddress = 'komal@punjabit.co.in';
$toAddress = 'info@Veerapolypack.com';
$bccAddress = 'komal@punjabit.co.in';

$clean = static function (string $value): string {
    return str_replace(["\r", "\n"], ' ', $value);
};

$subject = $formType === 'enquiry'
    ? 'New Product Enquiry from ' . $clean($name)
    : 'New Contact Form Submission from ' . $clean($name);

$bodyLines = [
    'You have received a new ' . ($formType === 'enquiry' ? 'product enquiry' : 'contact message') . ' from Veera Polypack website.',
    '',
    'Name: ' . $name,
];
if ($phone !== '') {
    $bodyLines[] = 'Phone: ' . $phone;
}
if ($email !== '') {
    $bodyLines[] = 'Email: ' . $email;
}
if ($productName !== '') {
    $bodyLines[] = 'Product: ' . $productName;
}
$bodyLines[] = 'Message: ' . ($message !== '' ? $message : '(No message provided)');
$body = implode("\r\n", $bodyLines);

function smtpRead($socket): string
{
    $response = '';
    while ($line = fgets($socket, 515)) {
        $response .= $line;
        if (isset($line[3]) && $line[3] === ' ') {
            break;
        }
    }
    return $response;
}

function smtpCommand($socket, string $command, int $expectedCode): bool
{
    fwrite($socket, $command . "\r\n");
    $res = smtpRead($socket);
    return (int) substr($res, 0, 3) === $expectedCode;
}

$socket = @fsockopen('ssl://' . $smtpHost, $smtpPort, $errno, $errstr, 15);
if (!$socket) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Unable to connect to mail server. Please try again later.']);
    exit;
}

stream_set_timeout($socket, 15);
$greeting = smtpRead($socket);
if ((int) substr($greeting, 0, 3) !== 220) {
    fclose($socket);
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Mail server greeting failed.']);
    exit;
}

$sent = false;
if (
    smtpCommand($socket, 'EHLO veerapolypack.com', 250) &&
    smtpCommand($socket, 'AUTH LOGIN', 334) &&
    smtpCommand($socket, base64_encode($smtpUser), 334) &&
    smtpCommand($socket, base64_encode($smtpPass), 235) &&
    smtpCommand($socket, 'MAIL FROM:<' . $fromAddress . '>', 250) &&
    smtpCommand($socket, 'RCPT TO:<' . $toAddress . '>', 250) &&
    smtpCommand($socket, 'RCPT TO:<' . $bccAddress . '>', 250) &&
    smtpCommand($socket, 'DATA', 354)
) {
    $headers = [
        'Date: ' . date('r'),
        'From: Veera Polypack <' . $fromAddress . '>',
        'To: <' . $toAddress . '>',
        'Subject: ' . $subject,
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
    ];
    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $headers[] = 'Reply-To: ' . $clean($name) . ' <' . $clean($email) . '>';
    }

    $data = implode("\r\n", $headers) . "\r\n\r\n" . str_replace("\n.", "\n..", $body) . "\r\n.";
    fwrite($socket, $data . "\r\n");
    $dataRes = smtpRead($socket);
    $sent = (int) substr($dataRes, 0, 3) === 250;
}

fwrite($socket, "QUIT\r\n");
fclose($socket);

if ($sent) {
    echo json_encode(['ok' => true, 'message' => 'Thank you! Your message has been sent successfully.']);
} else {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Failed to send email. Please try again or call +91 98030-31327.']);
}
