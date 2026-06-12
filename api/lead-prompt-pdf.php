<?php
// =============================================================================
// GET /api/lead-prompt-pdf.php?id=42
// Génère le prompt Claude Code (document interne) en HTML imprimable (§10, §12.4).
// Accès réservé aux admins authentifiés (session partagée avec admin/).
//
// Gabarit §10 pré-rempli avec les réponses du lead.
// Filet de secours intégré si services_phares est vide (§5.3, §10).
// =============================================================================

session_start();
if (empty($_SESSION['admin_ok'])) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Accès refusé. Connectez-vous au dashboard admin.';
    exit;
}

$envPath = __DIR__ . '/.env';
if (file_exists($envPath)) {
    foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if (!$line || $line[0] === '#' || !str_contains($line, '=')) continue;
        [$k, $v] = explode('=', $line, 2);
        $_ENV[trim($k)] = trim($v);
    }
}

require_once __DIR__ . '/config.php'; // $pdo

$id = (int)($_GET['id'] ?? 0);
if ($id < 1) {
    http_response_code(400);
    echo 'ID manquant.';
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM leads WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$lead = $stmt->fetch();

if (!$lead) {
    http_response_code(404);
    echo 'Lead introuvable.';
    exit;
}

// ── Helpers locaux ────────────────────────────────────────────────────────────
function h(?string $s): string {
    return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function val(?string $s, string $fallback = '-'): string {
    return h($s ?: $fallback);
}

// ── Données formatées ─────────────────────────────────────────────────────────
$options     = json_decode($lead['options'] ?? '[]', true) ?? [];
$palierPages = $lead['palier_pages'] ?? '-';

$optionLabels = [
    'galerie'      => 'Galerie / portfolio',
    'blog'         => 'Blog / actualités',
    'reservation'  => 'Prise de RDV / réservation',
    'espaceClient' => 'Espace client / connexion',
    'boutique'     => 'Boutique en ligne',
    'paiement'     => 'Paiement en ligne',
    'bilingue'     => 'Site bilingue (FR/EN)',
];

$baseInclus = [
    'Design responsive (mobile, tablette, desktop)',
    'Formulaire de contact',
    'Lien WhatsApp intégré',
    'Mise en ligne accompagnée',
    '1 révision incluse',
];
$palierLabels = [
    '1'   => '1 page',
    '2-3' => '2–3 pages',
    '4-6' => '4–6 pages',
    '7+'  => '7 pages et plus',
];
$objectifLabels = [
    'google'    => 'Être trouvé sur Google',
    'confiance' => 'Inspirer confiance',
    'contacts'  => 'Recevoir plus de contacts',
    'vente'     => 'Vendre en ligne',
    'rdv'       => 'Prendre des RDV',
    'export'    => 'Toucher des clients hors Cameroun',
    'image'     => 'Renforcer l\'image de marque',
];
$ambianceLabels = [
    'elegant'    => 'Élégant - sombre & raffiné',
    'minimaliste'=> 'Minimaliste - clair & aéré',
    'colore'     => 'Coloré - dynamique & vif',
    'naturel'    => 'Naturel - chaleureux, tons terreux',
    'corporate'  => 'Corporate - sérieux & pro',
    'accessible' => 'Accessible - doux & invitant',
    'luxe'       => 'Luxe - premium haut de gamme',
    'discuter'   => 'À discuter - je fais confiance au designer',
];

$secteur     = ($lead['secteur'] === 'Autre') ? ($lead['secteur_precise'] ?: 'Autre') : ($lead['secteur'] ?? '');
$secteurRaw  = $lead['secteur'] ?? '';  // pour le filet de secours
$ville       = ($lead['ville'] === 'Autre ville') ? ($lead['ville_precise'] ?: 'Autre') : ($lead['ville'] ?? '');
$objectif    = $objectifLabels[$lead['objectif_principal'] ?? ''] ?? ($lead['objectif_principal'] ?? '');
$ambiance    = $ambianceLabels[$lead['style_choisi'] ?? ''] ?? ($lead['style_choisi'] ?? '');
$palierAff   = $palierLabels[$palierPages] ?? $palierPages;
$bilingue    = in_array('bilingue', $options, true);
$servicesVide = empty(trim($lead['services_phares'] ?? ''));

// Liste des options cochées (hors bilingue, traité dans contraintes)
$optionsCochees = [];
foreach ($options as $cle) {
    if ($cle !== 'bilingue' && isset($optionLabels[$cle])) {
        $optionsCochees[] = $optionLabels[$cle];
    }
}

$dateGen   = date('d/m/Y H:i');
$refPrompt = 'PROMPT-' . str_pad($id, 4, '0', STR_PAD_LEFT);
$nomEntreprise = $lead['nom_entreprise'] ?: 'Projet web';

?><!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Prompt Claude Code - <?= h($nomEntreprise) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --accent:       #1F6B45;
      --accent-dark:  #14472D;
      --accent-light: #E8F5EE;
      --text:         #1A1A1A;
      --muted:        #6B7280;
      --border:       #E5E7EB;
      --bg:           #F9FAFB;
      --purple:       #7E22CE;
      --purple-light: #F5F3FF;
      --font: 'Inter', system-ui, sans-serif;
      --mono: 'JetBrains Mono', 'Fira Code', 'Cascadia Code', monospace;
    }

    body {
      font-family: var(--font);
      color: var(--text);
      background: #fff;
      font-size: 13px;
      line-height: 1.55;
      -webkit-font-smoothing: antialiased;
    }

    /* ── Barre d'action ───────────────────────────────────────────────────── */
    .print-bar {
      position: fixed;
      top: 0; left: 0; right: 0;
      background: var(--purple);
      color: #fff;
      padding: 10px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 13px;
      z-index: 100;
      box-shadow: 0 2px 8px rgba(0,0,0,.2);
    }
    .print-bar__left { display: flex; align-items: center; gap: 16px; }
    .print-bar a { color: rgba(255,255,255,.8); font-size: 12.5px; text-decoration: none; }
    .print-bar a:hover { color: #fff; }
    .print-bar button {
      background: #fff;
      color: var(--purple);
      border: none;
      padding: 7px 18px;
      border-radius: 6px;
      font-weight: 700;
      font-size: 13px;
      cursor: pointer;
    }
    .print-bar button:hover { background: #f5f3ff; }

    /* ── Layout ───────────────────────────────────────────────────────────── */
    .page-wrap {
      padding: 72px 24px 40px;
    }
    .doc {
      max-width: 780px;
      margin: 0 auto;
    }

    /* En-tête */
    .doc-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      padding-bottom: 18px;
      border-bottom: 3px solid var(--purple);
      margin-bottom: 28px;
    }
    .doc-badge {
      display: inline-block;
      font-size: 9.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .1em;
      background: var(--purple-light);
      color: var(--purple);
      padding: 3px 10px;
      border-radius: 4px;
      margin-bottom: 8px;
    }
    .doc-title {
      font-size: 22px;
      font-weight: 700;
      color: var(--text);
      line-height: 1.25;
    }
    .doc-ref { font-size: 11.5px; color: var(--muted); margin-top: 5px; }
    .doc-meta { text-align: right; font-size: 12px; color: var(--muted); line-height: 1.7; }
    .doc-meta strong { display: block; color: var(--text); font-size: 13px; font-weight: 600; margin-bottom: 2px; }

    /* Bloc d'avertissement filet de secours */
    .alert-fallback {
      background: #FFFBEB;
      border: 1.5px solid #FCD34D;
      border-radius: 8px;
      padding: 12px 16px;
      margin-bottom: 24px;
      font-size: 12px;
      color: #92400E;
    }
    .alert-fallback strong { color: #78350F; }

    /* Bloc prompt principal */
    .prompt-block {
      background: #F8F9FA;
      border: 1px solid var(--border);
      border-radius: 10px;
      overflow: hidden;
      margin-bottom: 24px;
    }
    .prompt-block-header {
      background: var(--accent);
      color: #fff;
      padding: 10px 18px;
      font-size: 11px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: .08em;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .prompt-code {
      font-family: var(--mono);
      font-size: 12.5px;
      line-height: 1.7;
      padding: 20px 22px;
      white-space: pre-wrap;
      word-break: break-word;
      color: var(--text);
      background: #FAFAFA;
    }

    /* Sections dans le prompt (pour le document HTML - pas la zone copiable) */
    .prompt-section {
      padding: 12px 22px;
      border-bottom: 1px solid var(--border);
    }
    .prompt-section:last-child { border-bottom: none; }
    .ps-label {
      font-size: 9.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .1em;
      color: var(--muted);
      margin-bottom: 10px;
    }
    .ps-line {
      display: flex;
      gap: 12px;
      margin-bottom: 6px;
      font-size: 12.5px;
    }
    .ps-key {
      font-weight: 600;
      color: var(--accent);
      font-family: var(--mono);
      font-size: 11.5px;
      min-width: 200px;
      flex-shrink: 0;
    }
    .ps-val { color: var(--text); word-break: break-word; }
    .ps-val.empty { color: var(--muted); font-style: italic; }
    .ps-val.fallback {
      color: #92400E;
      background: #FFFBEB;
      border-radius: 4px;
      padding: 1px 6px;
    }
    .ps-val.important { font-weight: 600; color: var(--accent-dark); }
    .contrainte {
      font-size: 12.5px;
      padding: 3px 0;
      color: var(--text);
    }
    .contrainte::before { content: '✓ '; color: var(--accent); font-weight: 700; }

    /* Bouton copier */
    .copy-wrap {
      display: flex;
      justify-content: flex-end;
      padding: 10px 18px;
      background: var(--bg);
      border-top: 1px solid var(--border);
    }
    .btn-copy {
      font-size: 12px;
      font-weight: 600;
      background: var(--accent);
      color: #fff;
      border: none;
      padding: 6px 16px;
      border-radius: 6px;
      cursor: pointer;
    }
    .btn-copy:hover { background: var(--accent-dark); }

    /* Pied de page */
    .doc-footer {
      border-top: 1px solid var(--border);
      padding-top: 14px;
      font-size: 11px;
      color: var(--muted);
      font-style: italic;
    }

    /* ── Print ────────────────────────────────────────────────────────────── */
    @media print {
      .print-bar { display: none !important; }
      .copy-wrap  { display: none !important; }
      .page-wrap  { padding: 0; }
      @page { margin: 16mm 14mm; }
    }
  </style>
</head>
<body>

<!-- Barre d'action (masquée à l'impression) -->
<div class="print-bar">
  <div class="print-bar__left">
    <span><i data-lucide="bot"></i> Prompt Claude Code - <?= h($nomEntreprise) ?></span>
    <a href="javascript:history.back()">← Retour au dashboard</a>
  </div>
  <button onclick="window.print()"><i data-lucide="printer"></i> Imprimer / Sauvegarder en PDF</button>
</div>

<div class="page-wrap">
<div class="doc">

  <!-- ── En-tête ──────────────────────────────────────────────────────────── -->
  <div class="doc-header">
    <div>
      <div class="doc-badge">Document interne</div>
      <div class="doc-title">Prompt de génération de maquette<br><?= h($nomEntreprise) ?></div>
      <div class="doc-ref"><?= h($refPrompt) ?> &nbsp;·&nbsp; Gabarit §10</div>
    </div>
    <div class="doc-meta">
      <strong>Lead #<?= (int)$lead['id'] ?></strong>
      Généré le <?= h($dateGen) ?><br>
      Langue : <?= $lead['langue'] === 'en' ? 'EN' : 'FR' ?>
    </div>
  </div>

  <!-- ── Alerte filet de secours si services_phares vide ──────────────────── -->
  <?php if ($servicesVide): ?>
  <div class="alert-fallback">
    <strong><i data-lucide="alert-triangle"></i> Filet de secours activé :</strong>
    le prospect n'a pas renseigné ses services / produits phares.
    Claude Code doit générer un contenu typique du secteur
    <strong>"<?= h($secteur ?: $secteurRaw ?: 'non précisé') ?>"</strong>
    (§5.3 - la maquette reste personnalisée par défaut).
  </div>
  <?php endif; ?>

  <!-- ── Prompt structuré ──────────────────────────────────────────────────── -->
  <div class="prompt-block">
    <div class="prompt-block-header">
      <span>Prompt - à coller dans Claude Code</span>
    </div>

    <!-- Contextuel §10 rendu lisible par sections -->

    <div class="prompt-section">
      <div class="ps-label">Instruction principale</div>
      <div style="font-size:13px;font-weight:600;color:var(--text);line-height:1.5">
        Crée une maquette de site web pour l'entreprise suivante.
      </div>
    </div>

    <div class="prompt-section">
      <div class="ps-label">Contexte (étape 1)</div>
      <div class="ps-line">
        <span class="ps-key">Entreprise</span>
        <span class="ps-val <?= $lead['nom_entreprise'] ? '' : 'empty' ?>">
          <?= val($lead['nom_entreprise'], 'Non renseigné') ?>
        </span>
      </div>
      <div class="ps-line">
        <span class="ps-key">Secteur</span>
        <span class="ps-val <?= $secteur ? '' : 'empty' ?>">
          <?= val($secteur, 'Non précisé') ?>
        </span>
      </div>
      <div class="ps-line">
        <span class="ps-key">Ville</span>
        <span class="ps-val <?= $ville ? '' : 'empty' ?>">
          <?= val($ville, 'Non précisée') ?>
        </span>
      </div>
      <div class="ps-line">
        <span class="ps-key">Description</span>
        <span class="ps-val <?= $lead['description'] ? '' : 'empty' ?>">
          <?= val($lead['description'], 'Non renseignée') ?>
        </span>
      </div>
      <div class="ps-line">
        <span class="ps-key">Objectif principal</span>
        <span class="ps-val <?= $objectif ? '' : 'empty' ?>">
          <?= val($objectif, 'Non précisé') ?>
        </span>
      </div>
    </div>

    <div class="prompt-section">
      <div class="ps-label">Périmètre - sections à inclure (étape 2)</div>
      <?php if (!empty($optionsCochees)): ?>
        <?php foreach ($optionsCochees as $opt): ?>
        <div class="ps-line">
          <span class="ps-key"></span>
          <span class="ps-val">✓ <?= h($opt) ?></span>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="ps-line">
          <span class="ps-key"></span>
          <span class="ps-val empty">Aucune option supplémentaire cochée (socle uniquement)</span>
        </div>
      <?php endif; ?>
      <?php if (($lead['type_site'] ?? '') !== 'complet'): ?>
      <div class="ps-line" style="margin-top:4px">
        <span class="ps-key">Nombre de pages</span>
        <span class="ps-val important"><?= val($palierAff, $palierPages) ?></span>
      </div>
      <?php endif; ?>
      <div class="ps-line" style="margin-top:8px">
        <span class="ps-key">Toujours inclus (socle)</span>
        <span class="ps-val">
          <?php foreach ($baseInclus as $item): ?>
            ✓ <?= h($item) ?><br>
          <?php endforeach; ?>
        </span>
      </div>
    </div>

    <div class="prompt-section">
      <div class="ps-label">Contenu à mettre en avant (étape 3)</div>
      <div class="ps-line">
        <span class="ps-key">Services / produits phares</span>
        <?php if ($servicesVide): ?>
          <span class="ps-val fallback">⚠️ Non renseigné - générer un contenu typique du secteur "<?= h($secteur ?: $secteurRaw ?: '…') ?>"</span>
        <?php else: ?>
          <span class="ps-val" style="white-space:pre-line"><?= val($lead['services_phares']) ?></span>
        <?php endif; ?>
      </div>
      <div class="ps-line">
        <span class="ps-key">Argument différenciant</span>
        <span class="ps-val <?= $lead['differenciation'] ? '' : 'empty' ?>">
          <?= val($lead['differenciation'], 'Non renseigné') ?>
        </span>
      </div>
      <div class="ps-line">
        <span class="ps-key">Action prioritaire visiteur</span>
        <span class="ps-val <?= $lead['action_prioritaire'] ? '' : 'empty' ?>">
          <?= val($lead['action_prioritaire'], 'Non précisée') ?>
        </span>
      </div>
    </div>

    <div class="prompt-section">
      <div class="ps-label">Direction artistique (étape 4)</div>
      <div class="ps-line">
        <span class="ps-key">Ambiance</span>
        <span class="ps-val <?= $ambiance ? '' : 'empty' ?>">
          <?= val($ambiance, 'Non précisée') ?>
        </span>
      </div>
      <div class="ps-line">
        <span class="ps-key">Couleurs</span>
        <span class="ps-val <?= $lead['couleurs'] ? '' : 'empty' ?>">
          <?= val($lead['couleurs'], 'Non précisées') ?>
        </span>
      </div>
      <div class="ps-line">
        <span class="ps-key">Sites de référence</span>
        <span class="ps-val <?= $lead['urls_reference'] ? '' : 'empty' ?>">
          <?= val($lead['urls_reference'], 'Non renseignés') ?>
        </span>
      </div>
      <div class="ps-line">
        <span class="ps-key">Logo disponible</span>
        <span class="ps-val">
          <?= $lead['logo'] === 'oui' ? 'Oui' : ($lead['logo'] === 'non' ? 'Non' : '<span class="empty">Non précisé</span>') ?>
        </span>
      </div>
    </div>

    <div class="prompt-section">
      <div class="ps-label">Contraintes</div>
      <?php if ($bilingue): ?>
        <div class="contrainte">Site bilingue FR/EN - adapter toutes les sections dans les deux langues</div>
      <?php endif; ?>
      <div class="contrainte">Design responsive, optimisé mobile en priorité</div>
      <div class="contrainte">
        Ton et vocabulaire adaptés au secteur
        <?= $secteur ? '(' . h($secteur) . ')' : '' ?>,
        à la ville <?= $ville ? '(' . h($ville) . ')' : '' ?>
        et à l'objectif "<?= val($objectif, 'non précisé') ?>"
      </div>
      <?php if ($servicesVide): ?>
        <div class="contrainte">
          <span style="color:#92400E">Filet de secours : services_phares vide → générer un contenu typique du secteur "<?= h($secteur ?: $secteurRaw ?: '…') ?>"</span>
        </div>
      <?php endif; ?>
    </div>

    <div class="copy-wrap">
      <button class="btn-copy" onclick="copyPrompt()"><i data-lucide="clipboard"></i> Copier le prompt brut</button>
    </div>
  </div>

  <!-- Prompt brut pour copie (caché visuellement, accessible via JS) -->
  <textarea id="raw-prompt" style="position:absolute;left:-9999px;top:-9999px;opacity:0" aria-hidden="true"
><?= "Crée une maquette de site web pour l'entreprise suivante.\n\n" ?>
<?= "CONTEXTE\n" ?>
<?= "- Entreprise : " . ($lead['nom_entreprise'] ?: 'Non renseigné') . "\n" ?>
<?= "- Secteur : " . ($secteur ?: 'Non précisé') . "\n" ?>
<?= "- Ville : " . ($ville ?: 'Non précisée') . "\n" ?>
<?= "- Description : " . ($lead['description'] ?: 'Non renseignée') . "\n" ?>
<?= "- Objectif principal : " . ($objectif ?: 'Non précisé') . "\n\n" ?>
<?= "PÉRIMÈTRE (sections à inclure)\n" ?>
<?php if (!empty($optionsCochees)): foreach ($optionsCochees as $opt): ?>
<?= "- " . $opt . "\n" ?>
<?php endforeach; else: ?>
<?= "- Socle uniquement (aucune option supplémentaire)\n" ?>
<?php endif; ?>
<?php if (($lead['type_site'] ?? '') !== 'complet'): ?>
<?= "- Nombre de pages : " . ($palierAff ?: $palierPages) . "\n" ?>
<?php endif; ?>
<?= "- Toujours inclus dans le socle : " . implode(', ', $baseInclus) . "\n\n" ?>
<?= "CONTENU À METTRE EN AVANT\n" ?>
<?php if ($servicesVide): ?>
<?= "- Services / produits phares : (non renseigné - générer un contenu typique du secteur \"" . ($secteur ?: $secteurRaw ?: '…') . "\")\n" ?>
<?php else: ?>
<?= "- Services / produits phares : " . ($lead['services_phares'] ?: '-') . "\n" ?>
<?php endif; ?>
<?= "- Argument différenciant : " . ($lead['differenciation'] ?: 'Non renseigné') . "\n" ?>
<?= "- Action prioritaire du visiteur : " . ($lead['action_prioritaire'] ?: 'Non précisée') . "\n\n" ?>
<?= "DIRECTION ARTISTIQUE\n" ?>
<?= "- Ambiance : " . ($ambiance ?: 'Non précisée') . "\n" ?>
<?= "- Couleurs : " . ($lead['couleurs'] ?: 'Non précisées') . "\n" ?>
<?= "- Sites de référence appréciés : " . ($lead['urls_reference'] ?: 'Aucun') . "\n" ?>
<?= "- Logo disponible : " . ($lead['logo'] === 'oui' ? 'Oui' : ($lead['logo'] === 'non' ? 'Non' : 'Non précisé')) . "\n\n" ?>
<?= "CONTRAINTES\n" ?>
<?php if ($bilingue): ?>
<?= "- Site bilingue FR/EN : oui - adapter toutes les sections dans les deux langues\n" ?>
<?php else: ?>
<?= "- Site bilingue FR/EN : non\n" ?>
<?php endif; ?>
<?= "- Design responsive, optimisé mobile\n" ?>
<?= "- Ton et vocabulaire adaptés au secteur, à la ville et à l'objectif ci-dessus\n" ?>
<?php if ($servicesVide): ?>
<?= "- FILET DE SECOURS : services phares non renseignés → générer un contenu typique du secteur \"" . ($secteur ?: $secteurRaw ?: '…') . "\"\n" ?>
<?php endif; ?>
</textarea>

  <!-- ── Pied de page ──────────────────────────────────────────────────────── -->
  <div class="doc-footer">
    Document interne - usage production uniquement.
    Généré le <?= h($dateGen) ?> depuis le dashboard devis_sites.com (lead #<?= (int)$lead['id'] ?>).
  </div>

</div><!-- /.doc -->
</div><!-- /.page-wrap -->

<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
<script>
lucide.createIcons();
function copyPrompt() {
    const ta = document.getElementById('raw-prompt');
    ta.select();
    ta.setSelectionRange(0, 99999);
    const btn = document.querySelector('.btn-copy');
    const original = btn.innerHTML;
    const copied = '<i data-lucide="check"></i> Copié !';
    function flash() {
        btn.innerHTML = copied;
        lucide.createIcons();
        setTimeout(() => { btn.innerHTML = original; lucide.createIcons(); }, 2000);
    }
    try {
        document.execCommand('copy');
        flash();
    } catch(e) {
        navigator.clipboard.writeText(ta.value).then(flash);
    }
}
</script>
</body>
</html>
