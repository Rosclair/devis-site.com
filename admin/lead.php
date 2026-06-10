<?php
// =============================================================================
// admin/lead.php - Fiche détail d'un lead (§12.1) + mise à jour statut/relance
// Accès : admin/lead.php?id=42
// =============================================================================

session_start();
require_once __DIR__ . '/_helpers.php';

require_admin(); // redirige vers index.php si non authentifié

try {
    $pdo = get_pdo();
} catch (PDOException $e) {
    die('<p style="font-family:sans-serif;padding:40px;color:#dc2626">Connexion DB impossible.<br><small>' . h($e->getMessage()) . '</small></p>');
}

$id = (int)($_GET['id'] ?? 0);
if ($id < 1) {
    header('Location: index.php');
    exit;
}

// ── Traitement POST (mise à jour statut + dernière relance) ───────────────────
$saveOk = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok() && ($_POST['action'] ?? '') === 'update_lead') {
    $newStatut  = in_array($_POST['statut'] ?? '', VALID_STATUTS, true) ? $_POST['statut'] : null;
    $rawRelance = trim($_POST['derniere_relance'] ?? '');
    // datetime-local : "2024-01-15T10:30" → "2024-01-15 10:30:00"
    $newRelance = $rawRelance ? str_replace('T', ' ', $rawRelance) . ':00' : null;

    $sets   = [];
    $params = [':id' => $id];
    if ($newStatut !== null) { $sets[] = 'statut = :statut';               $params[':statut']  = $newStatut; }
    if ($newRelance !== null) { $sets[] = 'derniere_relance = :relance';   $params[':relance'] = $newRelance; }

    if (!empty($sets)) {
        $pdo->prepare('UPDATE leads SET ' . implode(', ', $sets) . ' WHERE id = :id')
            ->execute($params);
        $saveOk = true;
    }
}

// ── Lecture du lead ───────────────────────────────────────────────────────────
$stmt = $pdo->prepare('SELECT * FROM leads WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$lead = $stmt->fetch();

if (!$lead) {
    header('Location: index.php');
    exit;
}

// Décoder le JSON options
$options = json_decode($lead['options'] ?? '[]', true) ?? [];

// Construire le lien retour (préserve les filtres passés via GET)
$backParams = array_filter([
    'statut' => $_GET['statut'] ?? '',
    'sort'   => $_GET['sort']   ?? '',
    'order'  => $_GET['order']  ?? '',
    'page'   => $_GET['page']   ?? '',
]);
$backUrl = 'index.php' . ($backParams ? '?' . http_build_query($backParams) : '');

// Valeur actuelle pour le champ datetime-local
$relanceValue = $lead['derniere_relance']
    ? substr(str_replace(' ', 'T', $lead['derniere_relance']), 0, 16)
    : '';

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Lead #<?= $lead['id'] ?> - <?= h($lead['prenom_nom'] ?: 'Sans nom') ?></title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>

<!-- ── Header ─────────────────────────────────────────────────────────────── -->
<header class="admin-header">
  <span class="admin-header__title">Dashboard <span>devis_sites.com</span></span>
  <form method="post" action="index.php" style="display:inline">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="logout">
    <button type="submit" class="btn-logout">Déconnexion</button>
  </form>
</header>

<main class="admin-body">

  <a href="<?= h($backUrl) ?>" class="detail-back">← Retour à la liste</a>

  <!-- En-tête de la fiche -->
  <div class="detail-header">
    <div>
      <h1 class="detail-name"><?= $lead['prenom_nom'] ? h($lead['prenom_nom']) : '<span class="muted">Nom non renseigné</span>' ?></h1>
      <div class="detail-meta">
        <?= badge($lead['statut']) ?>
        <span class="detail-meta__sep">·</span>
        <span class="muted">Lead #<?= $lead['id'] ?></span>
        <span class="detail-meta__sep">·</span>
        <span class="muted">Étape <?= (int)$lead['derniere_etape_atteinte'] ?>/7</span>
        <?php if ($lead['langue'] === 'en'): ?>
          <span class="detail-meta__sep">·</span>
          <span class="lang-flag" title="Lead en anglais">🇬🇧 EN</span>
        <?php endif; ?>
      </div>
    </div>
    <?php if ($lead['ancrage_min'] && $lead['ancrage_max']): ?>
    <div class="detail-ancrage-block">
      <span class="detail-ancrage__label">Ancrage</span>
      <div class="detail-ancrage">
        <span class="detail-ancrage__min"><?= fmt_fcfa((int)$lead['ancrage_min']) ?></span>
        <span class="detail-ancrage__sep"> – </span>
        <span class="detail-ancrage__max"><?= fmt_fcfa((int)$lead['ancrage_max']) ?></span>
      </div>
      <?php if ($lead['type_site']): ?>
      <span class="type-badge type-badge--<?= h($lead['type_site']) ?> type-badge--lg">
        Site <?= $lead['type_site'] === 'complet' ? 'complet' : 'vitrine' ?>
      </span>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </div>

  <div class="detail-grid">

    <!-- ── Colonne gauche : détail complet ─────────────────────────────────── -->
    <div class="detail-main">

      <!-- § 5.1 - Entreprise -->
      <div class="detail-card">
        <h3 class="detail-card__title">Entreprise (étape 1)</h3>
        <div class="detail-fields">
          <div class="detail-field">
            <span class="detail-field__label">Nom / marque</span>
            <span class="detail-field__value"><?= $lead['nom_entreprise'] ? h($lead['nom_entreprise']) : '<span class="muted">-</span>' ?></span>
          </div>
          <div class="detail-field">
            <span class="detail-field__label">Secteur</span>
            <span class="detail-field__value">
              <?= h($lead['secteur'] ?: '-') ?>
              <?php if ($lead['secteur_precise']): ?>
                <span class="muted"> - <?= h($lead['secteur_precise']) ?></span>
              <?php endif; ?>
            </span>
          </div>
          <div class="detail-field">
            <span class="detail-field__label">Ville</span>
            <span class="detail-field__value">
              <?= h($lead['ville'] ?: '-') ?>
              <?php if ($lead['ville_precise']): ?>
                <span class="muted"> - <?= h($lead['ville_precise']) ?></span>
              <?php endif; ?>
            </span>
          </div>
          <div class="detail-field detail-field--full">
            <span class="detail-field__label">Description (ce qu'il fait, pour qui)</span>
            <span class="detail-field__value"><?= $lead['description'] ? h($lead['description']) : '<span class="muted">Non renseigné</span>' ?></span>
          </div>
        </div>
      </div>

      <!-- § 5.2 - Périmètre -->
      <div class="detail-card">
        <h3 class="detail-card__title">Périmètre (étape 2)</h3>
        <div class="detail-fields">
          <div class="detail-field">
            <span class="detail-field__label">Objectif principal</span>
            <span class="detail-field__value">
              <?= $lead['objectif_principal']
                ? h(OBJECTIF_LABELS[$lead['objectif_principal']] ?? $lead['objectif_principal'])
                : '<span class="muted">-</span>' ?>
            </span>
          </div>
          <div class="detail-field">
            <span class="detail-field__label">Nombre de pages</span>
            <span class="detail-field__value">
              <?= $lead['palier_pages'] ? h(PALIER_LABELS[$lead['palier_pages']] ?? $lead['palier_pages']) : '<span class="muted">-</span>' ?>
            </span>
          </div>
          <div class="detail-field detail-field--full">
            <span class="detail-field__label">Options cochées</span>
            <?php if (!empty($options)): ?>
              <div class="chip-list">
                <?php foreach ($options as $opt): ?>
                  <span class="chip-display"><?= h(OPTION_LABELS[$opt] ?? $opt) ?></span>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <span class="detail-field__value muted">Aucune option</span>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- § 5.3 - Contenu -->
      <div class="detail-card">
        <h3 class="detail-card__title">Contenu à valoriser (étape 3)</h3>
        <div class="detail-fields">
          <div class="detail-field detail-field--full">
            <span class="detail-field__label">Services / produits phares</span>
            <span class="detail-field__value"><?= $lead['services_phares'] ? nl2br(h($lead['services_phares'])) : '<span class="muted">Non renseigné</span>' ?></span>
          </div>
          <div class="detail-field detail-field--full">
            <span class="detail-field__label">Différenciation</span>
            <span class="detail-field__value"><?= $lead['differenciation'] ? h($lead['differenciation']) : '<span class="muted">Non renseigné</span>' ?></span>
          </div>
          <div class="detail-field">
            <span class="detail-field__label">Action prioritaire visiteur</span>
            <span class="detail-field__value"><?= $lead['action_prioritaire'] ? h($lead['action_prioritaire']) : '<span class="muted">-</span>' ?></span>
          </div>
        </div>
      </div>

      <!-- § 5.4 - Style -->
      <div class="detail-card">
        <h3 class="detail-card__title">Direction artistique (étape 4)</h3>
        <div class="detail-fields">
          <div class="detail-field">
            <span class="detail-field__label">Ambiance choisie</span>
            <span class="detail-field__value"><?= $lead['style_choisi'] ? h($lead['style_choisi']) : '<span class="muted">-</span>' ?></span>
          </div>
          <div class="detail-field">
            <span class="detail-field__label">Logo disponible</span>
            <span class="detail-field__value"><?= $lead['logo'] === 'oui' ? 'Oui' : ($lead['logo'] === 'non' ? 'Non' : '<span class="muted">-</span>') ?></span>
          </div>
          <div class="detail-field">
            <span class="detail-field__label">Couleurs</span>
            <span class="detail-field__value"><?= $lead['couleurs'] ? h($lead['couleurs']) : '<span class="muted">-</span>' ?></span>
          </div>
          <div class="detail-field">
            <span class="detail-field__label">Sites de référence</span>
            <span class="detail-field__value"><?= $lead['urls_reference'] ? h($lead['urls_reference']) : '<span class="muted">-</span>' ?></span>
          </div>
        </div>
      </div>

      <!-- § 5.5 - Cadre -->
      <div class="detail-card">
        <h3 class="detail-card__title">Cadre (étape 5)</h3>
        <div class="detail-fields">
          <div class="detail-field">
            <span class="detail-field__label">Contenu disponible</span>
            <span class="detail-field__value"><?= h(CONTENU_LABELS[$lead['avancement_contenu'] ?? ''] ?? ($lead['avancement_contenu'] ?: '-')) ?></span>
          </div>
          <div class="detail-field">
            <span class="detail-field__label">Budget déclaré</span>
            <span class="detail-field__value"><?= h(BUDGET_LABELS[$lead['budget'] ?? ''] ?? ($lead['budget'] ?: '-')) ?></span>
          </div>
          <div class="detail-field">
            <span class="detail-field__label">Échéance souhaitée</span>
            <span class="detail-field__value"><?= h(ECHEANCE_LABELS[$lead['echeance'] ?? ''] ?? ($lead['echeance'] ?: '-')) ?></span>
          </div>
        </div>
      </div>

      <!-- § 5.6 - Coordonnées -->
      <div class="detail-card">
        <h3 class="detail-card__title">Coordonnées (étape 6)</h3>
        <div class="detail-fields">
          <div class="detail-field">
            <span class="detail-field__label">Prénom / Nom</span>
            <span class="detail-field__value"><?= $lead['prenom_nom'] ? h($lead['prenom_nom']) : '<span class="muted">-</span>' ?></span>
          </div>
          <div class="detail-field">
            <span class="detail-field__label">WhatsApp</span>
            <span class="detail-field__value">
              <?php if ($lead['whatsapp']): ?>
                <a href="https://wa.me/<?= h(preg_replace('/\D/', '', $lead['whatsapp'])) ?>" target="_blank" rel="noopener" class="wa-link">
                  <?= h($lead['whatsapp']) ?>
                </a>
              <?php else: ?><span class="muted">-</span><?php endif; ?>
            </span>
          </div>
          <div class="detail-field">
            <span class="detail-field__label">Email</span>
            <span class="detail-field__value">
              <?= $lead['email'] ? '<a href="mailto:' . h($lead['email']) . '">' . h($lead['email']) . '</a>' : '<span class="muted">-</span>' ?>
            </span>
          </div>
          <div class="detail-field">
            <span class="detail-field__label">Meilleur moment</span>
            <span class="detail-field__value"><?= h(MOMENT_LABELS[$lead['meilleur_moment'] ?? ''] ?? ($lead['meilleur_moment'] ?: '-')) ?></span>
          </div>
          <div class="detail-field">
            <span class="detail-field__label">Consentement</span>
            <span class="detail-field__value <?= $lead['consentement'] ? 'value--ok' : '' ?>">
              <?= $lead['consentement'] ? '<i data-lucide="check-circle-2"></i> Oui' : '<i data-lucide="x-circle"></i> Non' ?>
            </span>
          </div>
        </div>
      </div>

      <!-- Dates & suivi -->
      <div class="detail-card">
        <h3 class="detail-card__title">Dates & suivi automatique</h3>
        <div class="detail-fields">
          <div class="detail-field">
            <span class="detail-field__label">Première visite (date création)</span>
            <span class="detail-field__value muted"><?= $lead['date_creation'] ? date('d/m/Y H:i', strtotime($lead['date_creation'])) : '-' ?></span>
          </div>
          <div class="detail-field">
            <span class="detail-field__label">Date soumission complète</span>
            <span class="detail-field__value muted"><?= $lead['date_soumission'] ? date('d/m/Y H:i', strtotime($lead['date_soumission'])) : '-' ?></span>
          </div>
          <div class="detail-field">
            <span class="detail-field__label">Dernière relance</span>
            <span class="detail-field__value muted"><?= $lead['derniere_relance'] ? date('d/m/Y H:i', strtotime($lead['derniere_relance'])) : 'Pas encore relancé' ?></span>
          </div>
          <div class="detail-field">
            <span class="detail-field__label">Dernière étape atteinte</span>
            <span class="detail-field__value"><?= (int)$lead['derniere_etape_atteinte'] ?>/7</span>
          </div>
          <div class="detail-field">
            <span class="detail-field__label">Langue</span>
            <span class="detail-field__value"><?= $lead['langue'] === 'en' ? 'EN — Anglais' : 'FR — Français' ?></span>
          </div>
          <div class="detail-field">
            <span class="detail-field__label">Session UUID</span>
            <span class="detail-field__value muted" style="font-family:monospace;font-size:.78rem"><?= h($lead['session_uuid']) ?></span>
          </div>
        </div>
      </div>

    </div><!-- /.detail-main -->

    <!-- ── Colonne droite : actions ──────────────────────────────────────── -->
    <div class="detail-aside">

      <div class="action-card">
        <h3 class="action-card__title">Mettre à jour</h3>

        <?php if ($saveOk): ?>
        <div class="save-ok"><i data-lucide="check-circle-2"></i> Enregistré avec succès.</div>
        <?php endif; ?>

        <form method="post" action="lead.php?id=<?= $lead['id'] ?>&<?= h(http_build_query($backParams)) ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="update_lead">

          <div class="action-field">
            <label for="statut">Statut</label>
            <select id="statut" name="statut">
              <?php foreach (VALID_STATUTS as $s): ?>
              <option value="<?= h($s) ?>" <?= $lead['statut'] === $s ? 'selected' : '' ?>>
                <?= h(STATUT_LABELS[$s]) ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="action-field">
            <label for="relance">Date de la dernière relance</label>
            <input type="datetime-local" id="relance" name="derniere_relance"
                   value="<?= h($relanceValue) ?>">
          </div>

          <button type="submit" class="btn-save">Enregistrer</button>
        </form>
      </div>

      <!-- Contact rapide -->
      <?php if ($lead['whatsapp']): ?>
      <div class="action-card" style="margin-top:16px">
        <h3 class="action-card__title">Contact rapide</h3>
        <a href="https://wa.me/<?= h(preg_replace('/\D/', '', $lead['whatsapp'])) ?>"
           target="_blank" rel="noopener" class="btn-wa">
          <i data-lucide="message-circle"></i> Ouvrir WhatsApp
        </a>
        <?php if ($lead['email']): ?>
        <a href="mailto:<?= h($lead['email']) ?>" class="btn-email" style="margin-top:8px">
          <i data-lucide="mail"></i> Envoyer un email
        </a>
        <?php endif; ?>
      </div>
      <?php endif; ?>

      <!-- Documents PDF -->
      <div class="action-card" style="margin-top:16px">
        <h3 class="action-card__title">Documents</h3>
        <a href="../api/lead-devis-pdf.php?id=<?= $lead['id'] ?>"
           target="_blank" rel="noopener" class="btn-pdf-devis">
          <i data-lucide="file-text"></i> Télécharger le devis
        </a>
        <a href="../api/lead-prompt-pdf.php?id=<?= $lead['id'] ?>"
           target="_blank" rel="noopener" class="btn-pdf-prompt" style="margin-top:8px">
          <i data-lucide="bot"></i> Prompt Claude Code
        </a>
      </div>

    </div><!-- /.detail-aside -->

  </div><!-- /.detail-grid -->

</main>
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
<script>lucide.createIcons();</script>
</body>
</html>
