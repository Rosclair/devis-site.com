<?php
// =============================================================================
// admin/_helpers.php - Utilitaires partagés du dashboard admin (§12)
// =============================================================================

// ── Chargement .env ──────────────────────────────────────────────────────────
function load_env(): void {
    static $loaded = false;
    if ($loaded) return;
    $path = __DIR__ . '/../api/.env';
    if (!file_exists($path)) return;
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if (!$line || $line[0] === '#' || !str_contains($line, '=')) continue;
        [$k, $v] = explode('=', $line, 2);
        $_ENV[trim($k)] = trim($v);
    }
    $loaded = true;
}

// ── Connexion PDO ─────────────────────────────────────────────────────────────
function get_pdo(): PDO {
    load_env();
    return new PDO(
        sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $_ENV['DB_HOST'] ?? '127.0.0.1',
            $_ENV['DB_PORT'] ?? '3306',
            $_ENV['DB_NAME'] ?? 'devis_sites'
        ),
        $_ENV['DB_USER'] ?? 'root',
        $_ENV['DB_PASS'] ?? '',
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
}

// ── Sécurité ──────────────────────────────────────────────────────────────────

/** Échappe la sortie HTML */
function h(?string $s): string {
    return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Jeton CSRF (stocké en session) */
function csrf_token(): string {
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['_csrf'];
}

/** Champ caché CSRF à insérer dans chaque formulaire POST */
function csrf_field(): string {
    return '<input type="hidden" name="_csrf" value="' . h(csrf_token()) . '">';
}

/** Vérifie le jeton CSRF en timing-safe */
function csrf_ok(): bool {
    return isset($_SESSION['_csrf'])
        && hash_equals($_SESSION['_csrf'], $_POST['_csrf'] ?? '');
}

/** Redirige vers la page de login si la session n'est pas établie */
function require_admin(string $loginUrl = 'index.php'): void {
    if (empty($_SESSION['admin_ok'])) {
        header('Location: ' . $loginUrl);
        exit;
    }
}

// ── Formatage ─────────────────────────────────────────────────────────────────

/** 360000 → "360 000 FCFA", null → "-" */
function fmt_fcfa(?int $n): string {
    if ($n === null) return '-';
    return number_format($n, 0, '.', ' ') . ' FCFA';
}

/** Badge HTML coloré selon le statut */
function badge(string $statut): string {
    $labels = [
        'incomplet'        => 'Incomplet',
        'nouveau'          => 'Nouveau',
        'maquette_envoyee' => 'Maquette envoyée',
        'relance'          => 'Relancé',
        'signe'            => 'Signé',
        'mort'             => 'Sans suite',
    ];
    $label = $labels[$statut] ?? $statut;
    return '<span class="badge badge--' . h($statut) . '">' . h($label) . '</span>';
}

// ── Constantes métier ─────────────────────────────────────────────────────────

const VALID_STATUTS = ['incomplet', 'nouveau', 'maquette_envoyee', 'relance', 'signe', 'mort'];

const STATUT_LABELS = [
    'incomplet'        => 'Incomplet',
    'nouveau'          => 'Nouveau',
    'maquette_envoyee' => 'Maquette envoyée',
    'relance'          => 'Relancé',
    'signe'            => 'Signé',
    'mort'             => 'Sans suite',
];

const OBJECTIF_LABELS = [
    'google'    => 'Être trouvé sur Google',
    'confiance' => 'Inspirer confiance',
    'contacts'  => 'Recevoir plus de contacts',
    'vente'     => 'Vendre en ligne',
    'rdv'       => 'Prendre des RDV',
    'export'    => 'Clients hors Cameroun',
    'image'     => 'Image de marque',
];

const OPTION_LABELS = [
    'galerie'      => 'Galerie / portfolio',
    'blog'         => 'Blog / actualités',
    'boutique'     => 'Boutique en ligne',
    'reservation'  => 'Prise de RDV / réservation',
    'espaceClient' => 'Espace client / connexion',
    'bilingue'     => 'Site bilingue (FR / EN)',
];

const BUDGET_LABELS = [
    'moins_150k'  => '< 150 000 FCFA',
    '150k_300k'   => '150k – 300k FCFA',
    '300k_600k'   => '300k – 600k FCFA',
    '600k_plus'   => '600k+ FCFA',
    'ne_sait_pas' => 'Pas encore décidé',
];

const ECHEANCE_LABELS = [
    'urgent'      => 'Urgent',
    '1_3_mois'    => '1 à 3 mois',
    'pas_de_date' => 'Pas de date fixe',
];

const CONTENU_LABELS = [
    'oui'        => 'Oui, tout est prêt',
    'en_partie'  => 'En partie',
    'pas_encore' => 'Pas encore',
];

const MOMENT_LABELS = [
    'matin'      => 'Matin',
    'apres_midi' => 'Après-midi',
    'soir'       => 'Soir',
];

const PALIER_LABELS = [
    '1'   => '1 page',
    '2-3' => '2–3 pages',
    '4-6' => '4–6 pages',
    '7+'  => '7+ pages',
];
