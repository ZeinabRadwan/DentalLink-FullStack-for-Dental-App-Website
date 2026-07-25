<?php

// =======================
// CONFIGURATION
// =======================
$secret = '8a3d2f9c4b7e1d6a9f5c8e2b7a1d4f6e';
$repo = '/home/dentalink/public_html';
$composer = '/usr/local/bin/composer'; // Change if `which composer` returns a different path.

// =======================
// LOG FUNCTION
// =======================
function logMessage($message)
{
    global $repo;
    file_put_contents(
        $repo . '/deploy.log',
        '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL,
        FILE_APPEND
    );
}

logMessage('Webhook received.');

// =======================
// VERIFY GITHUB SIGNATURE
// =======================
$payload = file_get_contents('php://input');
$signature = $_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '';

if (!$signature) {
    http_response_code(403);
    logMessage('Missing signature.');
    exit('Missing signature');
}

$expected = 'sha256=' . hash_hmac('sha256', $payload, $secret);

if (!hash_equals($expected, $signature)) {
    http_response_code(403);
    logMessage('Invalid signature.');
    exit('Invalid signature');
}

// =======================
// ENVIRONMENT
// =======================
putenv('HOME=/home/dentalink');
putenv('COMPOSER_HOME=/home/dentalink/.composer');

chdir($repo);

$output = [];

$commands = [
    'git pull origin main',
    $composer . ' install --no-dev --optimize-autoloader',
    'php artisan migrate --force',
    'php artisan optimize:clear',
    'php artisan config:cache',
    'php artisan route:cache',
    'php artisan view:cache',
];

foreach ($commands as $command) {
    logMessage("Running: {$command}");

    $result = [];
    $exitCode = 0;

    exec(
        'export HOME=/home/dentalink && export COMPOSER_HOME=/home/dentalink/.composer && ' . $command . ' 2>&1',
        $result,
        $exitCode
    );

    file_put_contents(
        $repo . '/deploy.log',
        ">>> {$command}\n" .
        implode("\n", $result) .
        "\nExit Code: {$exitCode}\n" .
        str_repeat('-', 60) . "\n",
        FILE_APPEND
    );

    if ($exitCode !== 0) {
        http_response_code(500);
        exit("Deployment failed while running: {$command}");
    }
}

// =======================
// SAVE LOG
// =======================
file_put_contents(
    $repo . '/deploy.log',
    implode(PHP_EOL, $output) . PHP_EOL,
    FILE_APPEND
);

http_response_code(200);
echo "Deployment completed successfully";