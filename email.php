<?php
declare(strict_types=1);

// ---- Podešavanja ----
const RECIPIENT   = 'kontakt@markoradovanovic.rs';
const FROM_ADDR   = 'kontakt@markoradovanovic.rs'; // mora biti adresa sa tvog domena (SPF/DKIM)
const REDIRECT_OK = 'https://markoradovanovic.rs/kontakt.php?poslato=1';
const REDIRECT_ERR = 'https://markoradovanovic.rs/kontakt.php?greska=1';
const MIN_SECONDS_BETWEEN = 60; // ograničenje slanja po posetiocu

session_start();

function finish(string $url): never {
    header('Location: ' . $url, true, 303);
    exit;
}

// Samo POST
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit;
}

// Honeypot: u formu dodaj skriveno polje <input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">
// Botovi ga popune, ljudi ne.
if (!empty($_POST['website'])) {
    finish(REDIRECT_OK); // pravimo se da je uspelo
}

// Rate limit (po sesiji)
$now = time();
if (isset($_SESSION['last_send']) && ($now - (int)$_SESSION['last_send']) < MIN_SECONDS_BETWEEN) {
    finish(REDIRECT_ERR);
}

// Uzmi i očisti ulaz
function clean_line(mixed $v): string {
    $v = is_string($v) ? $v : '';
    $v = trim($v);
    return preg_replace('/[\r\n\t\0]+/', ' ', $v) ?? ''; // uklanja CR/LF (header injection)
}

$name    = clean_line($_POST['name'] ?? '');
$email   = clean_line($_POST['email'] ?? '');
$subject = clean_line($_POST['subject'] ?? '');
$message = is_string($_POST['message'] ?? null) ? trim($_POST['message']) : '';
$message = str_replace("\0", '', $message);

// Validacija
$valid =
    $name !== '' && mb_strlen($name) <= 100 &&
    filter_var($email, FILTER_VALIDATE_EMAIL) && mb_strlen($email) <= 254 &&
    $subject !== '' && mb_strlen($subject) <= 150 &&
    $message !== '' && mb_strlen($message) <= 5000;

if (!$valid) {
    finish(REDIRECT_ERR);
}

// Sastavi mejl
// From je uvek tvoj domen (inače mejl završava u spamu); posetilac ide u Reply-To.
mb_internal_encoding('UTF-8');
$encodedSubject = mb_encode_mimeheader('[Sajt] ' . $subject, 'UTF-8', 'B', "\r\n");
$encodedName    = mb_encode_mimeheader($name, 'UTF-8', 'B', "\r\n");

$headers = [
    'From'         => 'Sajt markoradovanovic.rs <' . FROM_ADDR . '>',
    'Reply-To'     => $encodedName . ' <' . $email . '>',
    'MIME-Version' => '1.0',
    'Content-Type' => 'text/plain; charset=UTF-8',
    'Content-Transfer-Encoding' => '8bit',
    'X-Mailer'     => 'PHP',
];

$body = "Ime: {$name}\nEmail: {$email}\n\n{$message}\n";

if (!mail(RECIPIENT, $encodedSubject, $body, $headers)) {
    error_log('Contact form: mail() failed');
    finish(REDIRECT_ERR); // ne otkrivaj detalje posetiocu
}

$_SESSION['last_send'] = $now;
finish(REDIRECT_OK);
