<?php

// Ensure writable temporary directories exist on Vercel's read-only filesystem
$tmpDirs = [
    '/tmp/bootstrap/cache',
    '/tmp/storage/app/private',
    '/tmp/storage/app/public',
    '/tmp/storage/fonts',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/cache/laravel-excel',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/views',
    '/tmp/storage/logs',
];

foreach ($tmpDirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Forward Vercel serverless requests to Laravel's public entry point
require __DIR__ . '/../public/index.php';
