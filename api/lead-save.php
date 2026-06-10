<?php
// =============================================================================
// POST /api/lead-save.php
// Sauvegarde progressive du lead (§12.2).
// Appelé silencieusement à chaque clic "Continuer" (étapes 1 à 5).
//
// Logique :
//   - Premier appel (étape 1) → INSERT avec statut='incomplet'
//   - Appels suivants        → UPDATE des champs envoyés uniquement
//   - Clé d'unicité          : session_uuid (généré côté frontend)
//   - statut reste 'incomplet' jusqu'à lead-finalize.php (étape 6)
// =============================================================================

require_once __DIR__ . '/_cors.php';
require_once __DIR__ . '/tarifs.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Méthode non autorisée. Utilisez POST.']);
    exit;
}

// --- Lecture et validation du corps JSON ---
$raw  = file_get_contents('php://input');
$body = json_decode($raw, true);

if (!is_array($body) || empty($body['session_uuid'])) {
    http_response_code(400);
    echo json_encode(['error' => 'session_uuid manquant ou corps JSON invalide.']);
    exit;
}

$uuid = trim($body['session_uuid']);
if (!preg_match('/^[0-9a-f\-]{36}$/i', $uuid)) {
    http_response_code(400);
    echo json_encode(['error' => 'session_uuid invalide (format UUID attendu).']);
    exit;
}

// --- Champs autorisés (liste blanche) ---
// Étape 6 et statut sont gérés exclusivement par lead-finalize.php.
const ALLOWED = [
    // Étape 1
    'nom_entreprise', 'secteur', 'secteur_precise',
    'ville', 'ville_precise', 'description',
    // Étape 2
    'objectif_principal', 'options', 'palier_pages',
    // Étape 3
    'services_phares', 'differenciation', 'action_prioritaire',
    // Étape 4
    'style_choisi', 'couleurs', 'urls_reference', 'logo',
    // Étape 5
    'avancement_contenu', 'budget', 'echeance',
    // Langue (propagée depuis l'accueil)
    'langue',
    // Suivi de progression
    'derniere_etape_atteinte',
];

// --- Extraction et nettoyage des champs autorisés ---
$fields = [];
foreach (ALLOWED as $col) {
    if (!array_key_exists($col, $body)) {
        continue;
    }
    $val = $body[$col];

    // "options" est un tableau JS → on le stocke en JSON
    if ($col === 'options') {
        $val = is_array($val) ? json_encode($val, JSON_UNESCAPED_UNICODE) : null;
    }

    // Chaînes vides → NULL pour ne pas polluer la DB
    if ($val === '') {
        $val = null;
    }

    $fields[$col] = $val;
}

if (empty($fields)) {
    http_response_code(400);
    echo json_encode(['error' => 'Aucun champ valide fourni.']);
    exit;
}

// --- Calcul de l'ancrage si les données de tarification sont présentes ---
// On re-calcule côté serveur pour garantir la cohérence avec tarifs.php
// (le frontend calcule en live pour l'affichage, le serveur calcule pour l'archive).
$options      = isset($body['options'])      && is_array($body['options'])     ? $body['options']      : null;
$palierPages  = isset($body['palier_pages']) && is_string($body['palier_pages']) ? $body['palier_pages'] : null;

if ($options !== null && $palierPages !== null) {
    $ancrage = estimer($options, $palierPages);
    $fields['ancrage_min'] = $ancrage['min'];
    $fields['ancrage_max'] = $ancrage['max'];
    $fields['type_site']   = classifierSite($options);
}

// --- Connexion ---
require_once __DIR__ . '/config.php'; // fournit $pdo

// --- Construction de la requête UPSERT ---
// INSERT … ON DUPLICATE KEY UPDATE exploite l'index UNIQUE sur session_uuid.
// Seuls les champs fournis dans cette requête sont mis à jour.

$insertCols   = array_merge(['session_uuid'], array_keys($fields));
$insertParams = array_merge([':session_uuid'], array_map(fn($c) => ":$c", array_keys($fields)));

$updateParts = array_map(fn($c) => "$c = VALUES($c)", array_keys($fields));

$sql = sprintf(
    'INSERT INTO leads (%s) VALUES (%s) ON DUPLICATE KEY UPDATE %s',
    implode(', ', $insertCols),
    implode(', ', $insertParams),
    implode(', ', $updateParts)
);

try {
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':session_uuid', $uuid);
    foreach ($fields as $col => $val) {
        $stmt->bindValue(":$col", $val); // PDO infère le type automatiquement
    }
    $stmt->execute();

    $leadId = $pdo->lastInsertId() ?: null;

    echo json_encode([
        'ok'                      => true,
        'lead_id'                 => $leadId ? (int) $leadId : null,
        'derniere_etape_atteinte' => $fields['derniere_etape_atteinte'] ?? null,
    ]);

} catch (PDOException $e) {
    error_log('[lead-save] ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Erreur lors de la sauvegarde.']);
}
