<?php

// =======================
// CONFIGURATION
// =======================
$secret = '8a3d2f9c4b7e1d6a9f5c8e2b7a1d4f6e';
$repo = '/home/dentalink/public_html';
$branch = 'main';
$composer = '/usr/local/bin/composer';
$git = '/usr/local/cpanel/3rdparty/lib/path-bin/git';

// =======================
// LOG FUNCTION
// =======================
function logMessage(string $message): void
{
    global $repo;
    file_put_contents(
        $repo . '/deploy.log',
        '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL,
        FILE_APPEND
    );
}

function fail(string $message, int $code = 500): void
{
    logMessage($message);
    http_response_code($code);
    header('Content-Type: text/plain; charset=UTF-8');
    exit($message);
}

function runCommand(string $command): array
{
    global $repo;

    $result = [];
    $exitCode = 0;

    $wrapped = implode(' && ', [
        'export HOME=/home/dentalink',
        'export COMPOSER_HOME=/home/dentalink/.composer',
        'export GIT_TERMINAL_PROMPT=0',
        'export PATH=/usr/local/bin:/usr/bin:/bin:$PATH',
        $command . ' 2>&1',
    ]);

    exec($wrapped, $result, $exitCode);

    $block = ">>> {$command}\n" .
        implode("\n", $result) .
        "\nExit Code: {$exitCode}\n" .
        str_repeat('-', 60) . "\n";

    file_put_contents($repo . '/deploy.log', $block, FILE_APPEND);

    return [
        'command' => $command,
        'output' => $result,
        'exitCode' => $exitCode,
        'text' => implode("\n", $result),
    ];
}

logMessage('Webhook received.');

// =======================
// VERIFY GITHUB SIGNATURE
// =======================
$payload = file_get_contents('php://input');
$signature = $_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '';

if (!$signature) {
    fail('Missing signature', 403);
}

$expected = 'sha256=' . hash_hmac('sha256', $payload, $secret);

if (!hash_equals($expected, $signature)) {
    fail('Invalid signature', 403);
}

$data = json_decode($payload, true);
$ref = $data['ref'] ?? '';

if ($ref !== '' && $ref !== "refs/heads/{$branch}") {
    http_response_code(200);
    exit("Ignored push to {$ref}");
}

// =======================
// ENVIRONMENT
// =======================
putenv('HOME=/home/dentalink');
putenv('COMPOSER_HOME=/home/dentalink/.composer');
putenv('GIT_TERMINAL_PROMPT=0');

if (!is_dir($repo)) {
    fail("Repo path does not exist: {$repo}");
}

chdir($repo);

$whoami = runCommand('whoami');
$gitVersion = runCommand("{$git} --version");

if ($gitVersion['exitCode'] !== 0) {
    fail(
        "Git binary not found at {$git}.\n" .
        "whoami: {$whoami['text']}\n" .
        $gitVersion['text']
    );
}

$commands = [
    // Fetch + hard reset avoids local merge conflicts on the server.
    "{$git} fetch --all --prune",
    "{$git} checkout {$branch}",
    "{$git} reset --hard origin/{$branch}",
    "{$composer} install --no-dev --optimize-autoloader",
    'php artisan migrate --force',
    'php artisan optimize:clear',
    'php artisan config:cache',
    'php artisan route:cache',
    'php artisan view:cache',
];

foreach ($commands as $command) {
    logMessage("Running: {$command}");
    $result = runCommand($command);

    if ($result['exitCode'] !== 0) {
        fail(
            "Deployment failed while running: {$command}\n\n" .
            $result['text'] . "\n\n" .
            "whoami: {$whoami['text']}\n" .
            "Check {$repo}/deploy.log for full details."
        );
    }
}

http_response_code(200);
header('Content-Type: text/plain; charset=UTF-8');
echo "Deployment completed successfully";
