<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once SHARED_PATH . '/Database.php';
require_once SHARED_PATH . '/Contact.php';
require_once SHARED_PATH . '/Newsletter.php';
require_once SHARED_PATH . '/CSRF.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('America/New_York');

function verify_hcaptcha(string $response): bool {
    $data = [
        'secret'   => HCAPTCHA_SECRET_KEY,
        'response' => $response,
        'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
    ];

    $ch = curl_init('https://hcaptcha.com/siteverify');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $responseData = curl_exec($ch);
    curl_close($ch);

    if ($responseData === false) {
        return false;
    }

    $result = json_decode($responseData, true);
    return isset($result['success']) && $result['success'] === true;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$db = new Database(DB_HOST, DB_NAME, DB_USER, DB_PASS);
$contactHandler = new Contact($db, NOTIFICATION_EMAIL, MAIL_MODE, UPLOAD_DIR . '/email_log.txt');
$newsletter = new Newsletter($db);

$formType = $_POST['form_type'] ?? 'contact';

// Handle newsletter subscription
if ($formType === 'newsletter') {
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    if ($email) {
        $newsletter->subscribe($email);
    }
    header('Location: thank_you.html');
    exit;
}

// Verify CSRF token
if (!CSRF::verify($_POST['csrf_token'] ?? null)) {
    if (MAIL_MODE !== 'log') {
        http_response_code(403);
        die('403 Forbidden: Invalid CSRF token.');
    }
}

// Verify hCaptcha (skip in log/testing mode)
if (MAIL_MODE !== 'log') {
    if (!isset($_POST['h-captcha-response']) || empty($_POST['h-captcha-response'])) {
        die('Error: Please complete the hCAPTCHA verification.');
    }
    if (!verify_hcaptcha($_POST['h-captcha-response'])) {
        die('Error: hCAPTCHA verification failed. Please try again.');
    }
}

// Validate required fields
$name         = trim($_POST['name'] ?? '');
$email        = trim($_POST['email'] ?? '');
$phone        = trim($_POST['phone'] ?? '');
$inquiryType  = trim($_POST['inquiry_type'] ?? $_POST['inquiryType'] ?? '');
$message      = trim($_POST['message'] ?? '');

if (empty($name) || empty($email) || empty($inquiryType) || empty($message)) {
    die('Form data is incomplete. Please ensure all required fields (name, email, inquiry type, and message) are filled out.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('Error: Invalid email format.');
}

// Handle property inquiry
if ($formType === 'property_inquiry') {
    $propertyTitle = htmlspecialchars($_POST['property_title'] ?? 'Unknown Property');
    $propertyId    = (int)($_POST['property_id'] ?? 0);
    $message       = "Property Inquiry: {$propertyTitle} (ID: {$propertyId})\n\n{$message}";
}

// Save to database and send notification
$contactHandler->saveContact([
    'name'         => $name,
    'email'        => $email,
    'phone'        => $phone,
    'inquiry_type' => $inquiryType,
    'message'      => $message,
]);

// Redirect to thank you page
header('Location: thank_you.html');
exit;
