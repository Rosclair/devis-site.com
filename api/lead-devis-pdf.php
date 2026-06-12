<?php
// =============================================================================
// GET /api/lead-devis-pdf.php?id=42
// Génère le devis client en HTML imprimable (§12.4, §9, §10).
// Accès réservé aux admins authentifiés (session partagée avec admin/).
//
// Règles absolues (§14) :
//   - JAMAIS de prix réduit / Pack Lancement
//   - JAMAIS le coefficient brut (×1.35) - traduit en ligne FCFA concrète (§9)
//   - Fourchette resserrée, haut accentué
// =============================================================================

session_start();
if (empty($_SESSION['admin_ok'])) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Accès refusé. Connectez-vous au dashboard admin.';
    exit;
}

require_once __DIR__ . '/tarifs.php';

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
function fmt(?int $n): string {
    if ($n === null) return '-';
    return number_format($n, 0, '.', ' ');
}

// ── Données du lead ───────────────────────────────────────────────────────────
$options     = json_decode($lead['options'] ?? '[]', true) ?? [];
$palierPages = $lead['palier_pages'] ?? '2-3';
$typeSite    = $lead['type_site'] ?? classifierSite($options);

$nomEntreprise = $lead['nom_entreprise'] ?: 'Projet web';
$secteurAff    = ($lead['secteur'] === 'Autre') ? ($lead['secteur_precise'] ?: 'Autre') : ($lead['secteur'] ?? '');
$villeAff      = ($lead['ville'] === 'Autre ville') ? ($lead['ville_precise'] ?: 'Autre') : ($lead['ville'] ?? '');

$ownerName  = $_ENV['OWNER_NAME']  ?? 'devis_sites.com';
$ownerEmail = $_ENV['OWNER_EMAIL'] ?? '';

$dateDevis = date('d/m/Y');
$refDevis  = 'DEVIS-' . str_pad($id, 4, '0', STR_PAD_LEFT);

// ── Construction des postes fixes ─────────────────────────────────────────────
$palierLabels = [
    '1'   => '1 page',
    '2-3' => '2–3 pages',
    '4-6' => '4–6 pages',
    '7+'  => '7 pages et plus',
];
$optionLabels = [
    'galerie'      => 'Galerie / portfolio',
    'blog'         => 'Blog / actualités',
    'reservation'  => 'Prise de RDV / réservation',
    'espaceClient' => 'Espace client / connexion',
    'boutique'     => 'Boutique en ligne',
    'paiement'     => 'Paiement en ligne',
];

$baseInclus = [
    'Design responsive (mobile, tablette, desktop)',
    'Formulaire de contact',
    'Lien WhatsApp intégré',
    'Mise en ligne accompagnée',
    '1 révision incluse',
];

$postesFixe = [];

// Socle toujours présent
$postesFixe[] = [
    'label'  => 'Site vitrine — socle de base',
    'detail' => '2–3 pages incluses',
    'items'  => $baseInclus,
    'min'    => TARIFS['socle']['min'],
    'max'    => TARIFS['socle']['max'],
];

// Options fixes cochées (hors bilingue qui est un coefficient)
foreach ($options as $cle) {
    if (isset(TARIFS['options'][$cle])) {
        $postesFixe[] = [
            'label'  => $optionLabels[$cle] ?? TARIFS['options'][$cle]['label'],
            'detail' => null,
            'min'    => TARIFS['options'][$cle]['min'],
            'max'    => TARIFS['options'][$cle]['max'],
        ];
    }
}

// Palier de pages : uniquement pour les sites vitrine et si coût > 0
// Les sites complets (boutique, réservation, etc.) ont les pages comprises — pas de double tarification.
if (classifierSite($options) === 'vitrine'
    && isset(TARIFS['pages'][$palierPages])
    && TARIFS['pages'][$palierPages]['min'] > 0
) {
    $postesFixe[] = [
        'label'  => 'Pages supplémentaires (' . ($palierLabels[$palierPages] ?? $palierPages) . ')',
        'detail' => null,
        'min'    => TARIFS['pages'][$palierPages]['min'],
        'max'    => TARIFS['pages'][$palierPages]['max'],
    ];
}

// Sous-total postes fixes
$sousMin = 0;
$sousMax = 0;
foreach ($postesFixe as $p) {
    $sousMin += $p['min'];
    $sousMax += $p['max'];
}

// ── Postes proportionnels (coefficients) - §9 : jamais le coefficient brut ───
// Le montant bilingue = écart entre total avec et sans coefficient.
$postesCoeff = [];
$totalMin = $sousMin;
$totalMax = $sousMax;

$coeffDescriptions = [
    'bilingue' => 'Gestion bilingue (FR/EN) - duplication des pages, intégration des traductions, sélecteur de langue, configuration technique (URLs et référencement par langue)',
];

foreach ($options as $cle) {
    if (isset(TARIFS['coefficients'][$cle])) {
        $f      = TARIFS['coefficients'][$cle]['facteur'];
        $newMin = (int) round($totalMin * $f);
        $newMax = (int) round($totalMax * $f);
        $postesCoeff[] = [
            'label' => $coeffDescriptions[$cle] ?? TARIFS['coefficients'][$cle]['label'],
            'min'   => $newMin - $totalMin,
            'max'   => $newMax - $totalMax,
        ];
        $totalMin = $newMin;
        $totalMax = $newMax;
    }
}
// $totalMin / $totalMax = fourchette finale (identique à estimer())

// ── Recalcul de sécurité pour cohérence avec estimer() ───────────────────────
$check = estimer($options, $palierPages);
if ($check['min'] !== $totalMin || $check['max'] !== $totalMax) {
    // Déphasage imprévu : on utilise les valeurs certifiées de estimer()
    $totalMin = $check['min'];
    $totalMax = $check['max'];
}

?><!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Devis - <?= h($nomEntreprise) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
  <style>
    /* ── Reset & base ───────────────────────────────────────────────────────── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --accent:       #1F6B45;
      --accent-light: #E8F5EE;
      --text:         #1A1A1A;
      --muted:        #6B7280;
      --border:       #E5E7EB;
      --bg-soft:      #F9FAFB;
      --font: 'Inter', system-ui, -apple-system, sans-serif;
    }

    body {
      font-family: var(--font);
      color: var(--text);
      background: #fff;
      font-size: 13px;
      line-height: 1.55;
      -webkit-font-smoothing: antialiased;
    }

    /* ── Barre d'action (masquée à l'impression) ────────────────────────────── */
    .print-bar {
      position: fixed;
      top: 0; left: 0; right: 0;
      background: var(--accent);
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
    .print-bar a {
      color: rgba(255,255,255,.8);
      font-size: 12.5px;
      text-decoration: none;
    }
    .print-bar a:hover { color: #fff; }
    .print-bar button {
      background: #fff;
      color: var(--accent);
      border: none;
      padding: 7px 18px;
      border-radius: 6px;
      font-weight: 700;
      font-size: 13px;
      cursor: pointer;
    }
    .print-bar button:hover { background: #f0fff4; }

    /* ── Document ───────────────────────────────────────────────────────────── */
    .page-wrap {
      padding: 72px 24px 40px;
    }
    .doc {
      max-width: 740px;
      margin: 0 auto;
      background: #fff;
    }

    /* En-tête */
    .doc-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      padding-bottom: 20px;
      border-bottom: 3px solid var(--accent);
      margin-bottom: 32px;
    }
    .doc-title {
      font-size: 30px;
      font-weight: 800;
      color: var(--accent);
      letter-spacing: -1px;
      line-height: 1.1;
    }
    .doc-ref {
      font-size: 11.5px;
      color: var(--muted);
      margin-top: 5px;
    }
    .doc-meta {
      text-align: right;
      font-size: 12px;
      color: var(--muted);
      line-height: 1.6;
    }
    .doc-meta strong { display: block; color: var(--text); font-size: 14px; font-weight: 700; margin-bottom: 2px; }

    /* Parties prestataire / client */
    .parties {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 24px;
      margin-bottom: 32px;
    }
    .party-block h4 {
      font-size: 9.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .09em;
      color: var(--muted);
      margin-bottom: 8px;
    }
    .party-block p { font-size: 12.5px; margin-bottom: 2px; color: var(--muted); }
    .party-name { font-weight: 700 !important; font-size: 14px !important; color: var(--text) !important; }

    /* Sections postes */
    .section { margin-bottom: 28px; }
    .section-title {
      font-size: 9.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .1em;
      color: var(--muted);
      margin-bottom: 10px;
      padding-bottom: 7px;
      border-bottom: 1px solid var(--border);
    }

    /* Tableau postes */
    table.postes {
      width: 100%;
      border-collapse: collapse;
    }
    table.postes thead th {
      font-size: 9.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .07em;
      color: var(--muted);
      text-align: left;
      padding: 6px 10px;
      background: var(--bg-soft);
      border-top: 1px solid var(--border);
      border-bottom: 1px solid var(--border);
    }
    table.postes thead th:last-child { text-align: right; }
    table.postes tbody td {
      padding: 10px 10px;
      border-bottom: 1px solid var(--border);
      vertical-align: top;
      font-size: 12.5px;
    }
    table.postes tbody tr:last-child td { border-bottom: none; }
    .td-label { color: var(--text); }
    .td-detail { font-size: 11px; color: var(--muted); margin-top: 2px; }
    .td-items { list-style: none; margin-top: 5px; }
    .td-items li { font-size: 11px; color: var(--muted); padding: 1px 0; }
    .td-items li::before { content: '✓ '; color: var(--accent); font-weight: 700; }
    .td-montant {
      text-align: right;
      white-space: nowrap;
      font-variant-numeric: tabular-nums;
      min-width: 160px;
    }
    .m-min { color: var(--muted); font-size: 11.5px; }
    .m-sep { color: var(--border); margin: 0 3px; }
    .m-max { font-weight: 700; color: var(--accent); font-size: 13px; }
    .m-cur { color: var(--muted); font-size: 11px; margin-left: 2px; }

    /* Note proportionnelle */
    .note-coeff {
      margin-top: 10px;
      font-size: 11px;
      color: var(--muted);
      font-style: italic;
    }

    /* Bloc total */
    .total-wrap {
      border: 2px solid var(--accent);
      border-radius: 10px;
      padding: 18px 22px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      margin-bottom: 14px;
    }
    .total-left { }
    .total-label { font-size: 14px; font-weight: 700; }
    .total-type {
      display: inline-block;
      font-size: 11px;
      font-weight: 600;
      padding: 3px 10px;
      border-radius: 999px;
      margin-top: 6px;
    }
    .type-vitrine { background: #F0F9FF; color: #0369A1; }
    .type-complet { background: #F5F3FF; color: #7E22CE; }
    .total-right { text-align: right; }
    .total-min-val { font-size: 15px; color: var(--muted); font-weight: 500; }
    .total-sep { color: var(--muted); margin: 0 5px; font-size: 18px; }
    .total-max-val { font-size: 26px; font-weight: 800; color: var(--accent); }
    .total-unit { font-size: 13px; font-weight: 600; color: var(--muted); margin-left: 3px; }

    /* Frais récurrents */
    .recurrents {
      background: var(--bg-soft);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 14px 18px;
      margin-bottom: 28px;
    }
    .recurrents h4 {
      font-size: 9.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .09em;
      color: var(--muted);
      margin-bottom: 8px;
    }
    .recurrents ul { list-style: none; }
    .recurrents li { font-size: 12px; color: var(--muted); padding: 2px 0; }
    .recurrents li strong { color: var(--text); }

    /* Pied de page */
    .doc-footer {
      border-top: 1px solid var(--border);
      padding-top: 16px;
      font-size: 11px;
      color: var(--muted);
      font-style: italic;
      line-height: 1.6;
    }

    /* ── Print A4 - une seule page ─────────────────────────────────────────── */
    @media print {
      @page { size: A4 portrait; margin: 11mm 13mm; }

      .print-bar { display: none !important; }
      .page-wrap { padding: 0; }

      body {
        font-size: 14px;
        line-height: 1.32;
        background: #fff;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
        color: #1A1A1A;
      }

      .doc { max-width: 100%; }

      /* ── En-tête ── */
      .doc-header {
        padding-bottom: 6px;
        margin-bottom: 9px;
        border-bottom-width: 2px;
      }
      .doc-title       { font-size: 17px; letter-spacing: -.5px; line-height: 1; }
      .doc-ref         { font-size: 13px;  margin-top: 2px; }
      .doc-meta        { font-size: 13px;  line-height: 1.4; }
      .doc-meta strong { font-size: 15px;  margin-bottom: 0; }

      /* ── Parties ── */
      .parties       { gap: 10px; margin-bottom: 9px; }
      .party-block h4 { font-size: 12px;  margin-bottom: 2px; }
      .party-block p  { font-size: 13.5px; margin-bottom: 1px; }
      .party-name     { font-size: 14.5px !important; }

      /* ── Sections postes ── */
      .section        { margin-bottom: 7px; }
      .section-title  { font-size: 12px; margin-bottom: 4px; padding-bottom: 2px; letter-spacing: .08em; }

      /* ── Tableau : layout fixe pour contrôler les colonnes ── */
      table.postes          { table-layout: fixed; }
      table.postes thead th {
        font-size: 12px;
        padding: 3px 7px;
        letter-spacing: .03em;
      }
      table.postes tbody td { padding: 4px 7px; font-size: 13.5px; vertical-align: top; }
      table.postes tbody tr:last-child td { border-bottom: none; }

      /* Colonne montant : largeur fixe, laisse le maximum à la désignation */
      .td-montant   { width: 88px; min-width: 0; font-size: 13.5px; }
      .td-detail    { font-size: 12.5px; margin-top: 1px; line-height: 1.3; }
      .m-min        { font-size: 13px; }
      .m-max        { font-size: 14px; }
      .m-cur        { font-size: 12.5px; }
      .note-coeff   { font-size: 12.5px; margin-top: 3px; }

      /* ── Bloc total ── */
      .total-wrap {
        padding: 7px 11px;
        margin-bottom: 6px;
        border-width: 1.5px;
        border-radius: 6px;
        gap: 10px;
      }
      .total-label   { font-size: 12.5px; }
      .total-type    { font-size: 13px;   padding: 2px 6px; margin-top: 2px; }
      .total-min-val { font-size: 15px; }
      .total-sep     { font-size: 16px;  margin: 0 2px; }
      .total-max-val { font-size: 19px; }
      .total-unit    { font-size: 13.5px; }

      /* ── Frais récurrents ── */
      .recurrents    { padding: 5px 9px;  margin-bottom: 6px; border-radius: 4px; }
      .recurrents h4 { font-size: 12px;   margin-bottom: 3px; }
      .recurrents li { font-size: 13.5px; padding: 1px 0; }

      /* ── Pied de page ── */
      .doc-footer { padding-top: 5px; font-size: 12.5px; line-height: 1.38; }
    }
  </style>
</head>
<body>

<!-- Barre d'action (masquée à l'impression) -->
<div class="print-bar">
  <div class="print-bar__left">
    <span><i data-lucide="file-text"></i> Devis - <?= h($nomEntreprise) ?></span>
    <a href="javascript:history.back()">← Retour au dashboard</a>
  </div>
  <button onclick="window.print()"><i data-lucide="printer"></i> Imprimer / Sauvegarder en PDF</button>
</div>

<div class="page-wrap">
<div class="doc">

  <!-- ── En-tête ──────────────────────────────────────────────────────────── -->
  <div class="doc-header">
    <div>
      <div class="doc-title">DEVIS</div>
      <div class="doc-ref"><?= h($refDevis) ?> &nbsp;·&nbsp; Estimation indicative</div>
    </div>
    <div class="doc-meta">
      <strong><?= h($ownerName) ?></strong>
      <?php if ($ownerEmail): ?><?= h($ownerEmail) ?><br><?php endif; ?>
      Date : <?= h($dateDevis) ?>
    </div>
  </div>

  <!-- ── Parties ──────────────────────────────────────────────────────────── -->
  <div class="parties">
    <div class="party-block">
      <h4>Prestataire</h4>
      <p class="party-name"><?= h($ownerName) ?></p>
      <?php if ($ownerEmail): ?><p><?= h($ownerEmail) ?></p><?php endif; ?>
    </div>
    <div class="party-block">
      <h4>Client</h4>
      <?php if ($lead['prenom_nom']): ?><p class="party-name"><?= h($lead['prenom_nom']) ?></p><?php endif; ?>
      <?php if ($nomEntreprise !== 'Projet web'): ?><p><?= h($nomEntreprise) ?></p><?php endif; ?>
      <?php $contexte = array_filter([$secteurAff, $villeAff]); ?>
      <?php if ($contexte): ?><p><?= h(implode(' · ', $contexte)) ?></p><?php endif; ?>
      <?php if ($lead['whatsapp']): ?><p>WhatsApp : <?= h($lead['whatsapp']) ?></p><?php endif; ?>
      <?php if ($lead['email']): ?><p><?= h($lead['email']) ?></p><?php endif; ?>
    </div>
  </div>

  <!-- ── Prestations incluses (postes fixes) ──────────────────────────────── -->
  <div class="section">
    <div class="section-title">Prestations incluses</div>
    <table class="postes">
      <thead>
        <tr>
          <th>Désignation</th>
          <th>Estimation</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($postesFixe as $p): ?>
        <tr>
          <td class="td-label">
            <?= h($p['label']) ?>
            <?php if (!empty($p['detail'])): ?>
              <div class="td-detail"><?= h($p['detail']) ?></div>
            <?php endif; ?>
            <?php if (!empty($p['items'])): ?>
              <ul class="td-items">
                <?php foreach ($p['items'] as $item): ?>
                  <li><?= h($item) ?></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </td>
          <td class="td-montant">
            <span class="m-min"><?= fmt($p['min']) ?></span>
            <span class="m-sep">–</span>
            <span class="m-max"><?= fmt($p['max']) ?></span>
            <span class="m-cur">FCFA</span>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- ── Prestations proportionnelles (coefficients) ──────────────────────── -->
  <?php if (!empty($postesCoeff)): ?>
  <div class="section">
    <div class="section-title">Prestations proportionnelles</div>
    <table class="postes">
      <thead>
        <tr>
          <th>Désignation</th>
          <th>Estimation</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($postesCoeff as $p): ?>
        <tr>
          <td class="td-label"><?= h($p['label']) ?></td>
          <td class="td-montant">
            <span class="m-min"><?= fmt($p['min']) ?></span>
            <span class="m-sep">–</span>
            <span class="m-max"><?= fmt($p['max']) ?></span>
            <span class="m-cur">FCFA</span>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <p class="note-coeff">* Certaines prestations sont estimées proportionnellement à la taille du projet.</p>
  </div>
  <?php endif; ?>

  <!-- ── Total ─────────────────────────────────────────────────────────────── -->
  <div class="total-wrap">
    <div class="total-left">
      <div class="total-label">Total estimatif</div>
      <span class="total-type <?= $typeSite === 'complet' ? 'type-complet' : 'type-vitrine' ?>">
        Site <?= $typeSite === 'complet' ? 'complet' : 'vitrine' ?>
      </span>
    </div>
    <div class="total-right">
      <span class="total-min-val"><?= fmt($totalMin) ?></span>
      <span class="total-sep">–</span>
      <span class="total-max-val"><?= fmt($totalMax) ?></span>
      <span class="total-unit">FCFA</span>
    </div>
  </div>

  <!-- ── Frais récurrents (affichés à part, §6.4) ─────────────────────────── -->
  <div class="recurrents">
    <h4>Frais récurrents annuels (non inclus dans ce devis)</h4>
    <ul>
      <li><strong>Nom de domaine :</strong> 12 000 – 17 000 FCFA / an</li>
      <li><strong>Hébergement web :</strong> 30 000 – 60 000 FCFA / an</li>
    </ul>
  </div>

  <!-- ── Pied de page ──────────────────────────────────────────────────────── -->
  <div class="doc-footer">
    Estimation indicative - le devis définitif est établi ensemble, après échange sur les détails du projet.<br>
    Prix exprimés en Francs CFA (FCFA). Validité de cette estimation : 30 jours à compter du <?= h($dateDevis) ?>.
  </div>

</div><!-- /.doc -->
</div><!-- /.page-wrap -->
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
<script>lucide.createIcons();</script>
</body>
</html>
