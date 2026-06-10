<?php
// Router for TYPO3 development server
$publicDir = __DIR__ . '/public';
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Allow static files to be served directly
if (preg_match('/\.(?:png|jpg|jpeg|gif|js|css|svg|ico|woff|woff2|txt|pdf)$/', $requestUri)) {
    return false;
}

// Everything else goes to index.php
$_SERVER['SCRIPT_FILENAME'] = $publicDir . '/index.php';
require_once $publicDir . '/index.php';
