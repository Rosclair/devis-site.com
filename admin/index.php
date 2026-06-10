<?php
// =============================================================================
// admin/index.php - Dashboard admin devis_sites.com (§12)
// Accès : http://localhost/devis_sites.com/admin/
// Protection : mot de passe PHP (ADMIN_PASS dans api/.env)
// =============================================================================

session_start();
require_once __DIR__ . '/_helpers.php';
load_env();

$adminPass  = $_ENV['ADMIN_PASS'] ?? '';
$loginError = false;

// ── Logout ────────────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'logout' && csrf_ok()) {
    $_SESSION = [];
    session_destroy();
    header('Location: index.php');
    exit;
}

// ── Login ─────────────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    if (!empty($adminPass) && hash_equals($adminPass, $_POST['password'] ?? '')) {
        session_regenerate_id(true);
        $_SESSION['admin_ok'] = true;
        header('Location: index.php');
        exit;
    }
    $loginError = true;
}

// ── Afficher la page de login si non authentifié ──────────────────────────────
if (empty($_SESSION['admin_ok'])) { ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin - Connexion</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="login-wrap">
  <div class="login-card">
    <p class="login-title">Dashboard admin</p>
    <p class="login-sub">devis_sites.com - accès restreint</p>
    <?php if ($loginError): ?>
    <p class="login-error">Mot de passe incorrect.</p>
    <?php endif; ?>
    <form method="post" action="index.php">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="login">
      <div class="login-field">
        <label for="pwd">Mot de passe</label>
        <input type="password" id="pwd" name="password" autofocus autocomplete="current-password">
      </div>
      <button type="submit" class="btn-primary">Accéder au dashboard</button>
    </form>
  </div>
</div>
</body>
</html>
<?php exit; }

// ── Authentifié - accès au dashboard ─────────────────────────────────────────

try {
    $pdo = get_pdo();
} catch (PDOException $e) {
    die('<p style="font-family:sans-serif;padding:40px;color:#dc2626">Connexion DB impossible. Vérifiez que XAMPP MySQL est démarré.<br><small>' . h($e->getMessage()) . '</small></p>');
}

// ── Traitement des actions POST ────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok() && ($_POST['action'] ?? '') === 'update_lead') {
    $id     = (int)($_POST['lead_id'] ?? 0);
    $statut = in_array($_POST['statut'] ?? '', VALID_STATUTS, true) ? $_POST['statut'] : null;

    if ($id > 0 && $statut !== null) {
        $pdo->prepare('UPDATE leads SET statut = :s WHERE id = :id')
            ->execute([':s' => $statut, ':id' => $id]);
    }

    // Redirige en préservant les filtres courants
    $qs = http_build_query(array_filter([
        'statut' => $_GET['statut'] ?? '',
        'sort'   => $_GET['sort']   ?? '',
        'order'  => $_GET['order']  ?? '',
        'page'   => $_GET['page']   ?? '',
    ]));
    header('Location: index.php' . ($qs ? '?' . $qs : ''));
    exit;
}

// ── Filtres & tri ─────────────────────────────────────────────────────────────
$validSorts  = ['date_creation', 'date_soumission', 'ancrage_max', 'statut', 'derniere_etape_atteinte'];
$statutFilter = in_array($_GET['statut'] ?? '', VALID_STATUTS, true) ? $_GET['statut'] : '';
$sort         = in_array($_GET['sort']   ?? '', $validSorts,   true) ? $_GET['sort']   : 'date_creation';
$order        = ($_GET['order'] ?? 'desc') === 'asc' ? 'ASC' : 'DESC';
$page         = max(1, (int)($_GET['page'] ?? 1));
$perPage      = 30;

// ── Stats tunnel (§12.3) ──────────────────────────────────────────────────────
$tunnelRows = $pdo->query('SELECT * FROM tunnel_stats ORDER BY etape')->fetchAll();
$baseCount  = (int)($tunnelRows[0]['arrivees'] ?? 0);

// ── Compteurs par statut (pour les onglets) ───────────────────────────────────
$countsStmt = $pdo->query('SELECT statut, COUNT(*) AS n FROM leads GROUP BY statut');
$statusCounts = [];
foreach ($countsStmt as $r) $statusCounts[$r['statut']] = (int)$r['n'];
$totalAll = array_sum($statusCounts);

// ── Requête leads ─────────────────────────────────────────────────────────────
$where  = $statutFilter ? 'WHERE statut = :statut' : '';
$params = $statutFilter ? [':statut' => $statutFilter] : [];

$totalStmt = $pdo->prepare("SELECT COUNT(*) FROM leads $where");
$totalStmt->execute($params);
$totalLeads = (int)$totalStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalLeads / $perPage));
$page       = min($page, $totalPages);
$offset     = ($page - 1) * $perPage;

$sql = "SELECT id, prenom_nom, whatsapp, secteur, secteur_precise, ville, ville_precise,
               objectif_principal, type_site, ancrage_min, ancrage_max, budget, echeance,
               langue, derniere_etape_atteinte, statut, date_creation, date_soumission
        FROM leads $where
        ORDER BY {$sort} {$order}
        LIMIT :lim OFFSET :off";
$stmt = $pdo->prepare($sql);
if ($statutFilter) $stmt->bindValue(':statut', $statutFilter);
$stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':off', $offset,  PDO::PARAM_INT);
$stmt->execute();
$leads = $stmt->fetchAll();

// ── Helpers locaux ────────────────────────────────────────────────────────────
function sort_url(string $col, string $current, string $currentOrder): string {
    $nextOrder = ($current === $col && $currentOrder === 'DESC') ? 'asc' : 'desc';
    $params = array_merge($_GET, ['sort' => $col, 'order' => $nextOrder, 'page' => 1]);
    return 'index.php?' . http_build_query($params);
}
function sort_arrow(string $col, string $current, string $currentOrder): string {
    if ($col !== $current) return '<span class="sort-arrow">↕</span>';
    return '<span class="sort-arrow sort-arrow--active">' . ($currentOrder === 'ASC' ? '↑' : '↓') . '</span>';
}
function filter_url(array $overrides): string {
    $params = array_merge($_GET, $overrides, ['page' => 1]);
    return 'index.php?' . http_build_query(array_filter($params, fn($v) => $v !== ''));
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard - Admin</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>

<!-- ── Header ─────────────────────────────────────────────────────────────── -->
<header class="admin-header">
  <span class="admin-header__title">Dashboard <span>Admin</span></span>
  <form method="post" action="index.php" style="display:inline">

    <?= csrf_field() ?>
    <input type="hidden" name="action" value="logout">
    <button type="submit" class="btn-logout">Déconnexion</button>
  </form>
</header>

<main class="admin-body">

  <!-- ── Suivi du tunnel §12.3 ──────────────────────────────────────────────── -->
  <section class="admin-section">
    <h2 class="section-title">Suivi du tunnel
      <span class="section-subtitle"><?= $totalAll ?> lead<?= $totalAll > 1 ? 's' : '' ?> au total</span>
    </h2>
    <div class="tunnel-grid">
      <div class="tunnel-row tunnel-row--header">
        <span>Étape</span><span class="text-right">Arrivées</span><span>Taux</span><span>Volume relatif</span>
      </div>
      <?php foreach ($tunnelRows as $i => $row):
        $arrivees = (int)$row['arrivees'];
        $prev     = $i > 0 ? (int)$tunnelRows[$i - 1]['arrivees'] : null;
        $rate     = ($prev !== null && $prev > 0) ? round($arrivees / $prev * 100) : null;
        $barPct   = $baseCount > 0 ? round($arrivees / $baseCount * 100) : 0;
        $rateCls  = $rate === null ? 'base' : ($rate >= 80 ? 'good' : ($rate >= 60 ? 'warn' : 'bad'));
      ?>
      <div class="tunnel-row">
        <span class="tunnel-label"><?= h($row['label']) ?></span>
        <span class="tunnel-count"><?= $arrivees ?></span>
        <span class="tunnel-rate tunnel-rate--<?= $rateCls ?>">
          <?= $rate !== null ? $rate . '%' : 'Base' ?>
        </span>
        <div class="tunnel-bar">
          <div class="tunnel-bar__fill" style="width:<?= $barPct ?>%"></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- ── Liste des leads ────────────────────────────────────────────────────── -->
  <section class="admin-section">
    <h2 class="section-title">Leads
      <?php if ($statutFilter): ?>
        <span class="section-subtitle">- filtrés : <?= h(STATUT_LABELS[$statutFilter] ?? $statutFilter) ?></span>
      <?php endif; ?>
    </h2>

    <!-- Onglets statut -->
    <div class="status-tabs">
      <a href="index.php" class="status-tab <?= !$statutFilter ? 'status-tab--active' : '' ?>">
        Tous <span class="tab-count"><?= $totalAll ?></span>
      </a>
      <?php foreach (VALID_STATUTS as $s): ?>
      <a href="<?= h(filter_url(['statut' => $s])) ?>"
         class="status-tab status-tab--<?= $s ?> <?= $statutFilter === $s ? 'status-tab--active' : '' ?>">
        <?= h(STATUT_LABELS[$s]) ?>
        <?php if (isset($statusCounts[$s])): ?>
          <span class="tab-count"><?= $statusCounts[$s] ?></span>
        <?php endif; ?>
      </a>
      <?php endforeach; ?>
    </div>

    <!-- Tri -->
    <div class="filters-bar">
      <span class="filter-label">Trier par :</span>
      <a href="<?= h(filter_url(['sort' => 'date_creation', 'order' => $sort === 'date_creation' && $order === 'DESC' ? 'asc' : 'desc'])) ?>"
         class="filter-chip <?= $sort === 'date_creation' ? 'filter-chip--active' : '' ?>">
        Date de création <?= sort_arrow('date_creation', $sort, $order) ?>
      </a>
      <a href="<?= h(filter_url(['sort' => 'date_soumission', 'order' => $sort === 'date_soumission' && $order === 'DESC' ? 'asc' : 'desc'])) ?>"
         class="filter-chip <?= $sort === 'date_soumission' ? 'filter-chip--active' : '' ?>">
        Date de soumission <?= sort_arrow('date_soumission', $sort, $order) ?>
      </a>
      <a href="<?= h(filter_url(['sort' => 'ancrage_max', 'order' => $sort === 'ancrage_max' && $order === 'DESC' ? 'asc' : 'desc'])) ?>"
         class="filter-chip <?= $sort === 'ancrage_max' ? 'filter-chip--active' : '' ?>">
        Montant <?= sort_arrow('ancrage_max', $sort, $order) ?>
      </a>
      <a href="<?= h(filter_url(['sort' => 'derniere_etape_atteinte', 'order' => $sort === 'derniere_etape_atteinte' && $order === 'DESC' ? 'asc' : 'desc'])) ?>"
         class="filter-chip <?= $sort === 'derniere_etape_atteinte' ? 'filter-chip--active' : '' ?>">
        Étape atteinte <?= sort_arrow('derniere_etape_atteinte', $sort, $order) ?>
      </a>
    </div>

    <!-- Tableau -->
    <?php if (empty($leads)): ?>
    <div class="empty-state">Aucun lead pour ce filtre.</div>
    <?php else: ?>
    <div class="table-wrap">
      <table class="leads-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Lead</th>
            <th>WhatsApp</th>
            <th>Secteur / Ville</th>
            <th>Objectif</th>
            <th>Type</th>
            <th>Ancrage</th>
            <th>Budget</th>
            <th>Échéance</th>
            <th>Étape</th>
            <th>Statut</th>
            <th>Date</th>
            <th>PDF</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($leads as $lead):
            $ville = $lead['ville'] === 'Autre ville' ? ($lead['ville_precise'] ?: 'Autre') : ($lead['ville'] ?: '-');
            $secteur = $lead['secteur'] === 'Autre' ? ($lead['secteur_precise'] ?: 'Autre') : ($lead['secteur'] ?: '-');
            $currentFilters = array_filter(['statut' => $statutFilter, 'sort' => $sort, 'order' => strtolower($order), 'page' => $page > 1 ? $page : '']);
            $qs = http_build_query($currentFilters);
          ?>
          <tr>
            <td class="cell-id" data-label="ID">
              <a href="lead.php?id=<?= $lead['id'] ?>&<?= h($qs) ?>" class="lead-link"><?= $lead['id'] ?></a>
            </td>
            <td class="cell-name" data-label="Lead">
              <a href="lead.php?id=<?= $lead['id'] ?>&<?= h($qs) ?>" class="lead-link">
                <?= $lead['prenom_nom'] ? h($lead['prenom_nom']) : '<span class="muted">-</span>' ?>
              </a>
              <?php if ($lead['langue'] === 'en'): ?>
                <span class="lang-flag" title="Lead EN">EN</span>
              <?php endif; ?>
            </td>
            <td class="cell-wa" data-label="WhatsApp"><?= $lead['whatsapp'] ? h($lead['whatsapp']) : '<span class="muted">-</span>' ?></td>
            <td class="cell-muted" data-label="Secteur / Ville">
              <?= h($secteur) ?><br>
              <small><?= h($ville) ?></small>
            </td>
            <td class="cell-muted" data-label="Objectif" title="<?= h(OBJECTIF_LABELS[$lead['objectif_principal']] ?? '') ?>">
              <?php
              $obj = $lead['objectif_principal'] ?? '';
              $objLabels = ['google'=>'Google','confiance'=>'Confiance','contacts'=>'Contacts','vente'=>'Vente','rdv'=>'RDV','export'=>'Export','image'=>'Image'];
              echo $obj ? h($objLabels[$obj] ?? $obj) : '<span class="muted">-</span>';
              ?>
            </td>
            <td data-label="Type">
              <?php if ($lead['type_site']): ?>
                <span class="type-badge type-badge--<?= h($lead['type_site']) ?>"><?= $lead['type_site'] === 'complet' ? 'Complet' : 'Vitrine' ?></span>
              <?php else: ?><span class="muted">-</span><?php endif; ?>
            </td>
            <td class="cell-ancrage" data-label="Ancrage">
              <?php if ($lead['ancrage_min'] && $lead['ancrage_max']): ?>
                <span class="ancrage-min"><?= fmt_fcfa((int)$lead['ancrage_min']) ?></span>
                <span class="ancrage-sep"> – </span>
                <span class="ancrage-max"><?= fmt_fcfa((int)$lead['ancrage_max']) ?></span>
              <?php else: ?><span class="muted">-</span><?php endif; ?>
            </td>
            <td class="cell-muted" data-label="Budget"><?= h(BUDGET_LABELS[$lead['budget'] ?? ''] ?? ($lead['budget'] ?: '-')) ?></td>
            <td class="cell-muted" data-label="Échéance"><?= h(ECHEANCE_LABELS[$lead['echeance'] ?? ''] ?? ($lead['echeance'] ?: '-')) ?></td>
            <td class="cell-step" data-label="Étape">
              <span class="step-dot <?= (int)$lead['derniere_etape_atteinte'] >= 6 ? 'step-dot--done' : '' ?>">
                <?= (int)$lead['derniere_etape_atteinte'] ?>/7
              </span>
            </td>
            <td data-label="Statut">
              <form method="post" action="index.php<?= $qs ? '?' . h($qs) : '' ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="action"  value="update_lead">
                <input type="hidden" name="lead_id" value="<?= $lead['id'] ?>">
                <select name="statut" class="status-select" onchange="this.form.submit()" aria-label="Statut du lead">
                  <?php foreach (VALID_STATUTS as $s): ?>
                  <option value="<?= h($s) ?>" <?= $lead['statut'] === $s ? 'selected' : '' ?>>
                    <?= h(STATUT_LABELS[$s]) ?>
                  </option>
                  <?php endforeach; ?>
                </select>
              </form>
            </td>
            <td class="cell-date" data-label="Date">
              <?php
              $d = $lead['date_soumission'] ?? $lead['date_creation'];
              echo $d ? date('d/m/y H:i', strtotime($d)) : '-';
              ?>
            </td>
            <td class="cell-docs" data-label="Documents">
              <a href="../api/lead-devis-pdf.php?id=<?= $lead['id'] ?>"
                 target="_blank" rel="noopener"
                 class="doc-btn doc-btn--devis"
                 title="Devis PDF"><i data-lucide="file-text"></i></a>
              <a href="../api/lead-prompt-pdf.php?id=<?= $lead['id'] ?>"
                 target="_blank" rel="noopener"
                 class="doc-btn doc-btn--prompt"
                 title="Prompt Claude Code"><i data-lucide="bot"></i></a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="pagination">
      <span class="pagination__info">
        <?= ($offset + 1) ?>–<?= min($offset + $perPage, $totalLeads) ?> sur <?= $totalLeads ?> lead<?= $totalLeads > 1 ? 's' : '' ?>
      </span>
      <div class="pagination__pages">
        <?php
        $pBase = array_merge($_GET, []);
        if ($page > 1): ?>
          <a href="<?= h('index.php?' . http_build_query(array_merge($pBase, ['page' => $page - 1]))) ?>" class="pagination__link">← Préc.</a>
        <?php endif;
        $start = max(1, $page - 2);
        $end   = min($totalPages, $page + 2);
        for ($p = $start; $p <= $end; $p++): ?>
          <a href="<?= h('index.php?' . http_build_query(array_merge($pBase, ['page' => $p]))) ?>"
             class="pagination__link <?= $p === $page ? 'pagination__link--active' : '' ?>"><?= $p ?></a>
        <?php endfor;
        if ($page < $totalPages): ?>
          <a href="<?= h('index.php?' . http_build_query(array_merge($pBase, ['page' => $page + 1]))) ?>" class="pagination__link">Suiv. →</a>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>
  </section>

</main>
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
<script>lucide.createIcons();</script>
</body>
</html>
