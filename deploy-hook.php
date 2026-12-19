<?php
// Publishes the site when GitHub reports a push to main.
// It only ever pulls this repository's main branch, so a forged request cannot publish anything else.
header('Content-Type: application/json');
header('Cache-Control: no-store');

const REPO   = '/home/yybqjyne/repositories/chateauderazac-site';
const TARGET = '/home/yybqjyne/chateauderazac.fr';
const FILES  = ['index.html','contact.php','deploy-hook.php','fr','de','nl','images','fonts','og.jpg','history','videos','robots.txt','sitemap.xml','llms.txt'];

$disabled = array_map('trim', explode(',', (string)ini_get('disable_functions')));
$canExec  = function_exists('exec') && !in_array('exec', $disabled, true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'ready', 'exec' => $canExec]);
    exit;
}
if (strpos($_SERVER['HTTP_USER_AGENT'] ?? '', 'GitHub-Hookshot/') !== 0) { http_response_code(403); echo '{"ok":false}'; exit; }

$event = $_SERVER['HTTP_X_GITHUB_EVENT'] ?? '';
if ($event === 'ping') { echo json_encode(['ok' => true, 'pong' => true, 'exec' => $canExec]); exit; }
$body = json_decode(file_get_contents('php://input') ?: '{}', true);
if ($event !== 'push' || ($body['ref'] ?? '') !== 'refs/heads/main') { echo '{"ok":true,"skipped":true}'; exit; }
if (!$canExec) { http_response_code(500); echo '{"ok":false,"error":"exec disabled"}'; exit; }

$lock = fopen(sys_get_temp_dir() . '/razac-deploy.lock', 'c');
if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) { http_response_code(429); echo '{"ok":false,"error":"busy"}'; exit; }

$log = [];
exec('cd ' . escapeshellarg(REPO) . ' && /usr/bin/git fetch origin main 2>&1 && /usr/bin/git reset --hard origin/main 2>&1', $log, $rc1);
$rc2 = 0;
if ($rc1 === 0) {
    $args = implode(' ', array_map(fn($f) => escapeshellarg(REPO . '/' . $f), FILES));
    exec('/bin/cp -R ' . $args . ' ' . escapeshellarg(TARGET) . ' 2>&1', $log, $rc2);
}
$ok = ($rc1 === 0 && $rc2 === 0);
@file_put_contents(sys_get_temp_dir() . '/razac-deploy.log', date('c') . ' ' . ($ok ? 'ok' : 'FAILED') . "\n" . implode("\n", $log) . "\n\n", FILE_APPEND);
if (!$ok) http_response_code(500);
echo json_encode(['ok' => $ok]);
