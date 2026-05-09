<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$paths = [
    $root . '/public',
    $root . '/src',
    $root . '/bin',
];

$errors = 0;
$count = 0;
foreach ($paths as $path) {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path));
    foreach ($iterator as $file) {
        if (!$file->isFile() || $file->getExtension() !== 'php') {
            continue;
        }
        $count++;
        $cmd = 'php -l ' . escapeshellarg($file->getPathname());
        passthru($cmd, $exitCode);
        if ($exitCode !== 0) {
            $errors++;
        }
    }
}

if ($errors > 0) {
    fwrite(STDERR, "Lint failed: {$errors} file(s) failed.\n");
    exit(1);
}

echo "Lint passed: {$count} PHP files.\n";
