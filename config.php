<?php
require_once __DIR__.'/vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
if (file_exists(__DIR__.'/.env')) {
  $dotenv->load();
}

return [
  'db' => [
    'dsn' => $_ENV['DB_DSN'] ?? 'mysql:host=127.0.0.1;dbname=letters;charset=utf8mb4',
    'user' => $_ENV['DB_USER'] ?? 'root',
    'pass' => $_ENV['DB_PASS'] ?? ''
  ],
  'paths' => [
    'templates' => $_ENV['TEMPLATE_DIR'] ?? __DIR__.'/templates',
    'pdf_storage' => $_ENV['PDF_STORAGE'] ?? __DIR__.'/storage/pdfs',
    'tmp' => $_ENV['TMP_DIR'] ?? __DIR__.'/storage/tmp'
  ]
];
