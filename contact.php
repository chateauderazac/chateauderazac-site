<?php
// Receives the contact form and the newsletter sign-up and emails them to the estate.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

const TO   = 'info@chateauderazac.fr';
const FROM = 'noreply@chateauderazac.fr';

function out($ok, $code = 200) { http_response_code($code); echo json_encode(['ok' => $ok]); exit; }
function clean($s, $max) { $s = trim((string)$s); $s = str_replace(["\r", "\0"], '', $s); return mb_substr($s, 0, $max); }
function line($s) { return trim(preg_replace('/[\r\n]+/', ' ', $s)); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(false, 405);
if (!empty($_POST['website'])) out(true);                       // honeypot: bots fill this, pretend success
$t = (int)($_POST['t'] ?? 0);
if ($t && (time() - intdiv($t, 1000)) < 3) out(true);            // submitted in under 3 seconds: bot

// Rate limit: 5 messages per hour per visitor
$key = sys_get_temp_dir() . '/razac_rl_' . md5($_SERVER['REMOTE_ADDR'] ?? '');
$hits = array_filter(is_file($key) ? (array)json_decode(@file_get_contents($key), true) : [], fn($x) => $x > time() - 3600);
if (count($hits) >= 5) out(false, 429);
$hits[] = time(); @file_put_contents($key, json_encode(array_values($hits)));

$type  = ($_POST['type'] ?? 'contact') === 'notes' ? 'notes' : 'contact';
$lang  = in_array(($_POST['lang'] ?? 'en'), ['fr','de','nl'], true) ? $_POST['lang'] : 'en';
$email = clean($_POST['email'] ?? '', 200);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) out(false, 422);

if ($type === 'notes') {
    $subject = 'Restoration notes sign-up (' . strtoupper($lang) . ')';
    $body = "Please add this address to the Restoration notes list:\n\n$email\n\nLanguage of page: $lang\n";
    $name = '';
} else {
    $name = clean($_POST['name'] ?? '', 120);
    $topic = clean($_POST['subject'] ?? 'General enquiry', 120);
    $msg = clean($_POST['message'] ?? '', 5000);
    if ($msg === '') out(false, 422);
    $subject = 'Website: ' . line($topic);
    $body = "From: " . line($name) . " <$email>\nPage language: $lang\n\n$msg\n";
}

$headers = [
    'From: Château de Razac website <' . FROM . '>',
    'Reply-To: ' . ($name !== '' ? '"' . str_replace('"', '', line($name)) . '" ' : '') . '<' . $email . '>',
    'Content-Type: text/plain; charset=UTF-8',
    'X-Mailer: chateauderazac.fr',
];
$ok = mail(TO, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, implode("\r\n", $headers), '-f' . FROM);
out($ok, $ok ? 200 : 500);
