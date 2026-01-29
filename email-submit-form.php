<?php

require_once 'security-headers.php';

//error logs
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/captcha_debug.log');
ini_set('error_reporting', E_ALL);
ini_set('error_log', __DIR__ . '/csrf_debug.log');



session_start();
header('Content-Type: application/json');

// Helper for JSON response
function respond($ok, $msg) {
  echo json_encode(['status' => $ok ? 'success' : 'error', 'message' => $msg]);
  exit;
}

// Require POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  error_log("CAPTCHA DEBUG: Invalid method " . $_SERVER['REQUEST_METHOD']);
  respond(false, 'Invalid request.');
}

// --- Rate limit: one submit per 10s ---
$now = time();
if (!isset($_SESSION['last_submit'])) $_SESSION['last_submit'] = 0;
if ($now - $_SESSION['last_submit'] < 10) {
  respond(false, 'Please wait a few seconds before submitting again.');
}
$_SESSION['last_submit'] = $now;

// --- Clean input ---
function clean_line($v) {
  $v = trim((string)$v);
  return str_replace(["\r","\n"], ' ', $v);
}

$name    = clean_line($_POST['name'] ?? '');
$phone   = clean_line($_POST['phone'] ?? '');
$email   = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$subject = clean_line($_POST['subject'] ?? 'Website Enquiry');
$message = trim($_POST['message'] ?? '');
$userCaptcha = trim($_POST['captcha'] ?? '');

// ANTI-AUTOMATION CHECKS
if (!empty($_POST['honeypot'])) {
    error_log("BOT DETECTED via honeypot");
    respond(false, 'Invalid request.');
}
if (empty($_POST['form_timestamp']) || (time() - (int)$_POST['form_timestamp'] > 600)) {
    respond(false, 'Form expired. Reload page.');
}

// --- Validate fields ---
if ($name==='' || $phone==='' || $email==='' || $message==='' || $userCaptcha==='') {
  error_log("CAPTCHA DEBUG: Missing fields. CAPTCHA input: [$userCaptcha]");
  respond(false, 'All fields are required.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  respond(false, 'Invalid email format.');
}

// Phone: exactly 10 digits
$phoneDigits = preg_replace('/\D/', '', $_POST['phone'] ?? '');
if (!preg_match('/^\d{10}$/', $phoneDigits)) {
    respond(false, 'Please enter a valid 10-digit phone number.');
}

// --- CAPTCHA SESSION CHECK ---
$serverCaptcha = $_SESSION['captcha_text'] ?? '';
error_log("CAPTCHA DEBUG: Session CAPTCHA=[$serverCaptcha] User input=[$userCaptcha]");

if ($serverCaptcha === '') {
    error_log("CAPTCHA DEBUG: No session CAPTCHA found");
    respond(false, 'Captcha expired. Please reload the page.');
}

// Case-sensitive, timing-safe comparison
if (!hash_equals($serverCaptcha, $userCaptcha)) {
    error_log("CAPTCHA DEBUG: MISMATCH! Expected=[$serverCaptcha] Got=[$userCaptcha]");
    unset($_SESSION['captcha_text']); // invalidate
    respond(false, 'Incorrect CAPTCHA.');
}


// SUCCESS: clear CAPTCHA for one-time use
unset($_SESSION['captcha_text']);
error_log("CAPTCHA DEBUG: MATCH! CAPTCHA cleared.");

// --- CSRF TOKEN VALIDATION ---
$submittedToken = $_POST['csrf_token'] ?? '';
if (!hash_equals($_SESSION['csrf_token'] ?? '', $submittedToken)) {
    error_log("CSRF DEBUG: Token mismatch or missing");
    unset($_SESSION['csrf_token']);
    respond(false, 'Security check failed. Please reload and try again.');
}
// SUCCESS: Invalidate token after use
unset($_SESSION['csrf_token']);
error_log("CSRF DEBUG: Token validated and cleared.");

// --- Build HTML mail ---
$html = '<html><body>'
      . '<h3>New Contact Form Message</h3>'
      . '<p><strong>Name:</strong> '.htmlspecialchars($name).'</p>'
      . '<p><strong>Email:</strong> '.htmlspecialchars($email).'</p>'
      . '<p><strong>Phone:</strong> '.htmlspecialchars($phoneDigits).'</p>'
      . '<p><strong>Subject:</strong> '.htmlspecialchars($subject).'</p>'
      . '<p><strong>Message:</strong><br>'.nl2br(htmlspecialchars($message)).'</p>'
      . '</body></html>';

// Send mail
$to = 'sales@amyntortech.com';
$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";
$headers .= "From: AI AmyntorTech <noreply@ai.amyntortech.com>\r\n";
$headers .= "Reply-To: ".$name." <".$email.">\r\n";

if (@mail($to, $subject, $html, $headers)) {
  error_log("CAPTCHA DEBUG: Mail sent successfully for $name");
  respond(true, 'Mail sent successfully.');
} else {
  $err = error_get_last();
  error_log("CAPTCHA DEBUG: Mail failed: " . ($err['message'] ?? 'unknown'));
  respond(false, 'Mail sending failed.');
}
?>
