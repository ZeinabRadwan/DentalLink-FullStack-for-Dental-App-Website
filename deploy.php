<?php

// ========= CONFIG =========
$secret = 'YOUR_SECRET_HERE';
$repoPath = '/home/YOUR_CPANEL_USERNAME/public_html'; // Change this!
// ==========================

$signature = $_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '';

if (!$signature) {
    http_response_code(403);
    exit('Missing signature');
}

$payload = file_get_contents('php://input');

$expected = 'sha256=' . hash_hmac('sha256', $payload, $secret);

if (!hash_equals($expected, $signature)) {
    http_response_code(403);
    exit('Invalid signature');
}

chdir($repoPath);

$output = [];

exec('git pull origin main 2>&1', $output);
exec('composer install --no-dev --optimize-autoloader 2>&1', $output);
exec('php artisan migrate --force 2>&1', $output);
exec('php artisan optimize:clear 2>&1', $output);
exec('php artisan config:cache 2>&1', $output);
exec('php artisan route:cache 2>&1', $output);
exec('php artisan view:cache 2>&1', $output);

file_put_contents(
    $repoPath . '/deploy.log',
    date('Y-m-d H:i:s') . PHP_EOL .
    implode(PHP_EOL, $output) . PHP_EOL .
    str_repeat('-', 60) . PHP_EOL,
    FILE_APPEND
);

echo "Deployment completed";