<?php
// Headers communs à tous les endpoints : JSON + CORS.
// APP_URL dans api/.env définit l'origine autorisée en production.
// En développement local, localhost:5173 / 5174 sont acceptés automatiquement.

header('Content-Type: application/json; charset=utf-8');

// Chargement minimal de APP_URL sans dépendre de config.php (évite PDO inutile ici)
$envPath = __DIR__ . '/.env';
$appUrl  = '';
if (file_exists($envPath)) {
    foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if (str_starts_with($line, 'APP_URL=')) {
            $appUrl = rtrim(trim(substr($line, 8)), '/');
            break;
        }
    }
}

$allowedOrigins = [
    'http://localhost:5173',
    'http://localhost:5174',
    'http://127.0.0.1:5173',
];

// Domaine de production lu depuis .env (ex. https://devis_sites.com)
if ($appUrl !== '') {
    $allowedOrigins[] = $appUrl;
}

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($origin, $allowedOrigins, true)) {
    header('Access-Control-Allow-Origin: ' . $origin);
} elseif (str_starts_with($origin, 'http://localhost') || str_starts_with($origin, 'http://127.0.0.1')) {
    // Fallback dev (curl, Postman, port alternatif)
    header('Access-Control-Allow-Origin: ' . $origin);
}

header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Max-Age: 86400'); // cache preflight 24h

// Réponse immédiate aux requêtes preflight OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}
