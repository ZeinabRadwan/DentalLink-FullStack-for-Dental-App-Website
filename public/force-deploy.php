<?php

/**
 * One-time server recovery deploy.
 * Upload this file next to deploy.php via cPanel File Manager, then open:
 *   https://dentallink.co/force-deploy.php?key=YOUR_KEY
 * Delete this file after a successful run.
 */

$key = '8a3d2f9c4b7e1d6a9f5c8e2b7a1d4f6e';
$repo = '/home/dentalink/public_html';
$branch = 'main';
$composer = '/usr/local/bin/composer';
$git = '/usr/local/cpanel/3rdparty/lib/path-bin/git';

header('Content-Type: text/plain; charset=UTF-8');

if (!hash_equals($key, (string) ($_GET['key'] ?? ''))) {
    http_response_code(403);
    exit("Forbidden\n");
}

function run(string $command): array
{
    $wrapped = implode(' && ', [
        'export HOME=/home/dentalink',
        'export COMPOSER_HOME=/home/dentalink/.composer',
        'export GIT_TERMINAL_PROMPT=0',
        'export PATH=/usr/local/bin:/usr/bin:/bin:$PATH',
        $command.' 2>&1',
    ]);

    $output = [];
    $code = 0;
    exec($wrapped, $output, $code);

    return [
        'command' => $command,
        'code' => $code,
        'text' => implode("\n", $output),
    ];
}

if (! is_dir($repo)) {
    http_response_code(500);
    exit("Repo path missing: {$repo}\n");
}

chdir($repo);

$commands = [
    "{$git} fetch --all --prune",
    "{$git} checkout {$branch}",
    "{$git} reset --hard origin/{$branch}",
    "{$git} clean -fd",
    "{$composer} install --no-dev --optimize-autoloader",
    'php artisan migrate --force',
    'php artisan optimize:clear',
    'php artisan config:cache',
    'php artisan route:cache',
    'php artisan view:cache',
];

$log = [];
foreach ($commands as $command) {
    $result = run($command);
    $log[] = ">>> {$command}";
    $log[] = $result['text'];
    $log[] = "Exit: {$result['code']}";
    $log[] = str_repeat('-', 60);

    if ($result['code'] !== 0) {
        http_response_code(500);
        echo "FORCE DEPLOY FAILED\n\n".implode("\n", $log)."\n";
        exit;
    }
}

echo "FORCE DEPLOY OK\n\n".implode("\n", $log)."\n";
echo "Delete force-deploy.php from the server now.\n";
