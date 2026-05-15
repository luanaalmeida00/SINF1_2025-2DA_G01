<?php
include '../../includes/db.php';
include '../../includes/bll_ratings.php';

/* ── Alteração de estado ── */
if (isset($_GET['delete_id'], $_GET['type'])) {
    $rid  = (int) $_GET['delete_id'];
    $type = $_GET['type'];
    if ($rid > 0) {
        if ($type === 'evento')   setRatingEventState($pdo, $rid, 0);
        if ($type === 'barraca')  setRatingTentState($pdo, $rid, 0);
    }
    header('Location: manage_ratings.php');
    exit;
}
if (isset($_GET['restore_id'], $_GET['type'])) {
    $rid  = (int) $_GET['restore_id'];
    $type = $_GET['type'];
    if ($rid > 0) {
        if ($type === 'evento')   setRatingEventState($pdo, $rid, 1);
        if ($type === 'barraca')  setRatingTentState($pdo, $rid, 1);
    }
    header('Location: manage_ratings.php');
    exit;
}

$ratings = getAllRatingsForTable($pdo);
$stats   = getRatingsStats($pdo);

/* Helpers */
function starsHtml(int $score): string {
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        $html .= $i <= $score
            ? '<i class="bi bi-star-fill"></i>'
            : '<i class="bi bi-star"></i>';
    }
    return $html;
}

$monthMap = [
    'Jan'=>'Jan','Feb'=>'Fev','Mar'=>'Mar','Apr'=>'Abr',
    'May'=>'Mai','Jun'=>'Jun','Jul'=>'Jul','Aug'=>'Ago',
    'Sep'=>'Set','Oct'=>'Out','Nov'=>'Nov','Dec'=>'Dez'
];
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerir Avaliações – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>

<?php include '../../includes/header.php'; ?>

<!-- Breadcrumb -->
<div class="admin-breadcrumb">
  <div class="container">
    <span><a href="dashboard.php" class="admin-bc-link"><i class="bi bi-shield-lock me-1"></i>Dashboard</a> <span class="admin-bc-sep">/</span> Gerir Avaliações</span>
    <span class="admin-badge">Admin</span>
  </div>
</div>

<div class="container" style="padding: 2.5rem 0 4rem;">

  <!-- Page header -->
  <div class="dash-welcome">
    <div>
      <h1 class="dash-title"><i class="bi bi-star-half me-2" style="color:#E9C46A"></i>Gerir Avaliações</h1>
      <p class="dash-subtitle">Consulta e gere avaliações feitas pelos utilizadores a eventos e barracas.</p>
    </div>
  </div>

  <!-- Stats -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(233,196,106,0.12);color:#E9C46A"><i class="bi bi-star-fill"></i></div>
        <div><div class="stat-value"><?= $stats['total'] ?></div><div class="stat-label">Total</div></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(106,13,173,0.15);color:#6a0dad"><i class="bi bi-calendar-event"></i></div>
        <div><div class="stat-value"><?= $stats['total_eventos'] ?></div><div class="stat-label">A eventos</div></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(42,157,143,0.12);color:#2A9D8F"><i class="bi bi-house-door"></i></div>
        <div><div class="stat-value"><?= $stats['total_barracas'] ?></div><div class="stat-label">A barracas</div></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(233,196,106,0.12);color:#E9C46A"><i class="bi bi-bar-chart"></i></div>
        <div><div class="stat-value"><?= $stats['media_geral'] ?? '—' ?></div><div class="stat-label">Média geral</div></div>
      </div>
    </div>
  </div>

  <!-- Toolbar -->
  <div class="manage-toolbar">
    <div class="manage-search">
      <i class="bi bi-search"></i>
      <input type="text" placeholder="Pesquisar por utilizador ou alvo..." id="searchInput" oninput="filterTable()">
    </div>
    <div class="manage-filters">
      <select id="filterType" onchange="filterTable()" class="manage-select">
        <option value="">Todos os tipos</option>
        <option value="evento">Evento</option>
        <option value="barraca">Barraca</option>
      </select>
      <select id="filterStars" onchange="filterTable()" class="manage-select">
        <option value="">Todas as notas</option>
        <option value="5">★★★★★ 5</option>
        <option value="4">★★★★☆ 4</option>
        <option value="3">★★★☆☆ 3</option>
        <option value="2">★★☆☆☆ 2</option>
        <option value="1">★☆☆☆☆ 1</option>
      </select>
      <select id="filterState" onchange="filterTable()" class="manage-select">
        <option value="">Todos os estados</option>
        <option value="1">Ativa</option>
        <option value="0">Inativa</option>
      </select>
    </div>
  </div>

  <!-- Table -->
  <div class="manage-table-wrap">
    <table class="manage-table" id="ratingTable">
      <thead>
        <tr>
          <th style="width:48px"></th>
          <th>Utilizador</th>
          <th>Avaliado</th>
          <th>Tipo</th>
          <th>Nota</th>
          <th>Data</th>
          <th>Estado</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($ratings as $r):
            $dt       = new DateTime($r['created_at']);
            $dateDisp = str_replace(array_keys($monthMap), array_values($monthMap), $dt->format('j M Y'));
            $initials = implode('', array_map(fn($w) => strtoupper($w[0]), array_slice(explode(' ', $r['user_name']), 0, 2)));
            $colors   = ['#457B9D','#6a0dad','#E9C46A','#8338EC','#2A9D8F','#06A77D','#F4A261','#E63946'];
            $color    = $colors[crc32($r['user_name']) % count($colors)];
            $textColor = in_array($color, ['#E9C46A','#F4A261']) ? '#111' : '#fff';
            $userName = htmlspecialchars($r['user_name']);
            $target   = htmlspecialchars($r['target_name']);
            $typeLabel = $r['type'] === 'evento' ? 'Evento' : 'Barraca';
        ?>
        <tr data-name="<?= strtolower($r['user_name'] . ' ' . $r['target_name']) ?>"
            data-type="<?= $r['type'] ?>"
            data-stars="<?= $r['score'] ?>"
            data-state="<?= $r['state'] ?>">
          <td>
            <?php if (!empty($r['profile_pic'])): ?>
              <img src="../../<?= htmlspecialchars(str_replace('\\', '/', $r['profile_pic'])) ?>"
                  alt="<?= $userName ?>"
                  style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid <?= $color ?>;">
            <?php else: ?>
              <div class="tbl-avatar" style="background:<?= $color ?>;color:<?= $textColor ?>">
                <?= $initials ?>
              </div>
            <?php endif; ?>
          </td>
          <td><span class="tbl-name"><?= $userName ?></span></td>
          <td><span class="tbl-local"><?= $target ?></span></td>
          <td><span class="tbl-tag"><?= $typeLabel ?></span></td>
          <td>
            <span class="rating-stars-display">
              <?= starsHtml((int) $r['score']) ?>
              <span><?= $r['score'] ?></span>
            </span>
          </td>
          <td><span class="tbl-local"><?= $dateDisp ?></span></td>
          <td>
            <?php if ($r['state']): ?>
              <span class="state-badge state-active"><i class="bi bi-check-lg"></i> Ativa</span>
            <?php else: ?>
              <span class="state-badge state-inactive"><i class="bi bi-x-lg"></i> Inativa</span>
            <?php endif; ?>
          </td>
          <td class="tbl-actions">
            <a href="rating_detail.php?id=<?= $r['id'] ?>&type=<?= $r['type'] ?>"
              class="tbl-btn tbl-btn-view" title="Ver detalhe">
              <i class="bi bi-eye"></i>
            </a>
            <?php if ($r['state']): ?>
              <a href="manage_ratings.php?delete_id=<?= $r['id'] ?>&type=<?= $r['type'] ?>"
                class="tbl-btn tbl-btn-del" title="Desativar">
                <i class="bi bi-x-lg"></i>
              </a>
            <?php else: ?>
              <a href="manage_ratings.php?restore_id=<?= $r['id'] ?>&type=<?= $r['type'] ?>"
                class="tbl-btn tbl-btn-restore" title="Ativar">
                <i class="bi bi-check-lg"></i>
              </a>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div class="manage-table-footer">
      <span id="tableCount"><?= count($ratings) ?> avaliação<?= count($ratings) !== 1 ? 'ões' : '' ?></span>
    </div>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function filterTable() {
  const search = document.getElementById('searchInput').value.toLowerCase();
  const type   = document.getElementById('filterType').value;
  const stars  = document.getElementById('filterStars').value;
  const state  = document.getElementById('filterState').value;
  const rows   = document.querySelectorAll('#ratingTable tbody tr');
  let visible  = 0;

  rows.forEach(row => {
    const matchSearch = row.dataset.name.includes(search);
    const matchType   = !type  || row.dataset.type  === type;
    const matchStars  = !stars || row.dataset.stars  === stars;
    const matchState  = !state || row.dataset.state  === state;
    const show = matchSearch && matchType && matchStars && matchState;
    row.style.display = show ? '' : 'none';
    if (show) visible++;
  });

  document.getElementById('tableCount').textContent =
    visible + ' avaliação' + (visible !== 1 ? 'ões' : '');
}
</script>
</body>
</html>