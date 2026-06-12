<?php
// =============================================================================
// POST /api/lead-finalize.php
// Validation de l'étape 6 (coordonnées) et passage 'incomplet' → 'nouveau'.
//
// Logique (§12.2) :
//   1. Valide les champs obligatoires (WhatsApp + consentement)
//   2. Met à jour les coordonnées dans le lead existant
//   3. Relit options + palier_pages depuis la DB pour calculer l'ancrage final
//      côté serveur (vérité unique : tarifs.php)
//   4. Passe statut → 'nouveau', enregistre date_soumission, etape → 6
//   5. Retourne la fourchette et le type de site pour la page résultat
// =============================================================================

require_once __DIR__ . '/_cors.php';
require_once __DIR__ . '/tarifs.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Méthode non autorisée. Utilisez POST.']);
    exit;
}

// --- Lecture du corps JSON ---
$body = json_decode(file_get_contents('php://input'), true);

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

// --- Validation des champs obligatoires de l'étape 6 ---
$errors = [];

$prenomNom      = trim($body['prenom_nom']      ?? '');
$whatsapp       = trim($body['whatsapp']         ?? '');
$email          = trim($body['email']            ?? '');
$meilleurMoment = $body['meilleur_moment']       ?? null;
$consentement   = $body['consentement']          ?? false;
$langue         = in_array($body['langue'] ?? '', ['fr', 'en'], true) ? $body['langue'] : 'fr';

if (empty($prenomNom)) {
    $errors['prenom_nom'] = 'Ce champ m\'aide à mieux vous conseiller.';
}

// WhatsApp : requis, au moins 8 chiffres (format camerounais ou international)
if (empty($whatsapp)) {
    $errors['whatsapp'] = 'Vérifiez votre numéro - c\'est là que j\'enverrai votre maquette.';
} elseif (!preg_match('/^\+?[\d\s\-]{8,20}$/', $whatsapp)) {
    $errors['whatsapp'] = 'Vérifiez votre numéro - c\'est là que j\'enverrai votre maquette.';
}

// Email : optionnel, mais validé si fourni
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Cet email semble incomplet.';
}

// Consentement : obligatoire (§5.6)
if (!$consentement) {
    $errors['consentement'] = 'Cochez cette case pour que je puisse vous recontacter.';
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['error' => 'Champs invalides.', 'fields' => $errors]);
    exit;
}

// --- Connexion ---
require_once __DIR__ . '/config.php'; // fournit $pdo

// --- Vérification que le lead existe ---
$stmtCheck = $pdo->prepare('SELECT id, options, palier_pages FROM leads WHERE session_uuid = :uuid LIMIT 1');
$stmtCheck->execute([':uuid' => $uuid]);
$lead = $stmtCheck->fetch();

if (!$lead) {
    http_response_code(404);
    echo json_encode(['error' => 'Session introuvable. Recommencez le formulaire.']);
    exit;
}

// --- Calcul de l'ancrage final (source de vérité : tarifs.php, §6.2) ---
// On relit options depuis la DB pour garantir que le calcul est cohérent
// avec ce que le prospect a réellement coché, même si le frontend a envoyé
// des valeurs différentes entre les étapes.
$optionsRaw  = $lead['options'] ?? '[]';
$optionsArr  = json_decode($optionsRaw, true) ?? [];
$palierPages = $lead['palier_pages'] ?? '2-3';

$ancrage  = estimer($optionsArr, $palierPages);
$typeSite = classifierSite($optionsArr);

// --- Mise à jour : coordonnées + statut + ancrage finalisé ---
$sql = '
    UPDATE leads SET
        prenom_nom               = :prenom_nom,
        whatsapp                 = :whatsapp,
        email                    = :email,
        meilleur_moment          = :meilleur_moment,
        consentement             = 1,
        langue                   = :langue,
        ancrage_min              = :ancrage_min,
        ancrage_max              = :ancrage_max,
        type_site                = :type_site,
        statut                   = \'nouveau\',
        derniere_etape_atteinte  = 7,
        date_soumission          = NOW()
    WHERE session_uuid = :uuid
';

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':prenom_nom'      => $prenomNom,
        ':whatsapp'        => $whatsapp,
        ':email'           => $email !== '' ? $email : null,
        ':meilleur_moment' => in_array($meilleurMoment, ['matin', 'apres_midi', 'soir'], true)
                                ? $meilleurMoment : null,
        ':langue'          => $langue,
        ':ancrage_min'     => $ancrage['min'],
        ':ancrage_max'     => $ancrage['max'],
        ':type_site'       => $typeSite,
        ':uuid'            => $uuid,
    ]);

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Lead introuvable ou déjà finalisé.']);
        exit;
    }

    // --- Notification email ---
    $leadId   = (int)$lead['id'];
    $adminUrl = rtrim($_ENV['APP_URL'] ?? '', '/') . '/admin/lead.php?id=' . $leadId;
    $to       = 'rostandngagoum@gmail.com';
    $from     = 'notification@devis-site.6myworker.com';
    $subject  = '=?UTF-8?B?' . base64_encode("Nouveau lead #$leadId — $prenomNom") . '?=';

    $momentLabels = ['matin' => 'Matin', 'apres_midi' => 'Après-midi', 'soir' => 'Soir'];
    $body = "Nouveau lead reçu sur devis-sites.com\r\n\r\n"
          . "Nom      : $prenomNom\r\n"
          . "WhatsApp : $whatsapp\r\n"
          . "Email    : " . ($email !== '' ? $email : '-') . "\r\n"
          . "Moment   : " . ($momentLabels[$meilleurMoment] ?? '-') . "\r\n"
          . "Ancrage  : " . number_format($ancrage['min'], 0, '.', ' ')
          .             ' – ' . number_format($ancrage['max'], 0, '.', ' ') . " FCFA\r\n"
          . "Type     : $typeSite\r\n"
          . "Langue   : " . strtoupper($langue) . "\r\n\r\n"
          . "Accéder au lead dans l'admin :\r\n$adminUrl\r\n";

    $headers = implode("\r\n", [
        "From: Devis Sites <$from>",
        "Reply-To: $from",
        "Content-Type: text/plain; charset=UTF-8",
        "X-Mailer: PHP/" . PHP_VERSION,
    ]);

    @mail($to, $subject, $body, $headers);

    // Réponse : la fourchette + type retournés au frontend pour la page résultat
    echo json_encode([
        'ok'          => true,
        'statut'      => 'nouveau',
        'ancrage_min' => $ancrage['min'],
        'ancrage_max' => $ancrage['max'],
        'type_site'   => $typeSite,
    ]);

} catch (PDOException $e) {
    error_log('[lead-finalize] ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Erreur lors de la finalisation.']);
}
