<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerir Barracas – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>
 
<?php
include '../../includes/db.php';
include '../../includes/bll_tents.php';
include '../../includes/header.php';
 
/* ── Alteração de estado (desativar / ativar) ── */
if (isset($_GET['delete_id'])) {
    $deleteId = (int) $_GET['delete_id'];
    if ($deleteId > 0) {
        setTentState($pdo, $deleteId, 0);
    }
    header('Location: manage_tents.php');
    exit;
}
 
if (isset($_GET['restore_id'])) {
    $restoreId = (int) $_GET['restore_id'];
    if ($restoreId > 0) {
        setTentState($pdo, $restoreId, 1);
    }
    header('Location: manage_tents.php');
    exit;
}
 
$tents = getAllTentsForTable($pdo);
?>
 
<!-- Breadcrumb -->
<div class="admin-breadcrumb">
  <div class="container">
    <span>
      <a href="http://localhost/SINF/SINF1_queima_das_fitas/pages/admin/dashboard.php" class="admin-bc-link">
        <i class="bi bi-shield-lock me-1"></i>Dashboard
      </a>
      <span class="admin-bc-sep">/</span> Gerir Barracas
    </span>
    <span class="admin-badge">Admin</span>
  </div>
</div>
 
<div class="container" style="padding: 2.5rem 0 4rem;">
 
  <!-- Page header -->
  <div class="dash-welcome">
    <div>
      <h1 class="dash-title"><i class="bi bi-house-door me-2" style="color:#2A9D8F"></i>Gerir Barracas</h1>
      <p class="dash-subtitle">Gere as barracas das faculdades, horários e localizações.</p>
    </div>
    <a href="new_tent.php" class="btn-roxo"><i class="bi bi-plus-lg me-2"></i>Nova Barraca</a>
  </div>
 
  <!-- Filters + search -->
  <div class="manage-toolbar">
    <div class="manage-search">
      <i class="bi bi-search"></i>
      <input type="text" placeholder="Pesquisar barraca ou faculdade..." id="searchInput" oninput="filterTable()">
    </div>
    <div class="manage-filters">
      <select id="filterHours" onchange="filterTable()" class="manage-select">
        <option value="">Todos os horários</option>
        <option value="19">Abre às 19h</option>
        <option value="20">Abre às 20h</option>
        <option value="21">Abre às 21h</option>
      </select>
    </div>
  </div>
 
  <!-- Table -->
  <div class="manage-table-wrap">
    <table class="manage-table" id="tentTable">
      <thead>
        <tr>
          <th style="width:48px"></th>
          <th>Sigla</th>
          <th>Faculdade</th>
          <th>Horário</th>
          <th>Localização</th>
          <th>Rating</th>
          <th>Estado</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($tents as $tent):
            $openHour  = (int) substr($tent['opening_time'], 0, 2);
            $closeHour = (int) substr($tent['closing_time'], 0, 2);
            $openFmt   = ltrim(substr($tent['opening_time'], 0, 5), '0') ?: '0:00';
            $closeFmt  = ltrim(substr($tent['closing_time'], 0, 5), '0') ?: '0:00';
            // Formatar como "20h" / "3h30"
            $openDisp  = $openHour  . 'h' . (substr($tent['opening_time'],  3, 2) !== '00' ? substr($tent['opening_time'],  3, 2) : '');
            $closeDisp = $closeHour . 'h' . (substr($tent['closing_time'], 3, 2) !== '00' ? substr($tent['closing_time'], 3, 2) : '');
            $acronym   = htmlspecialchars($tent['faculty_acronym']);
            $faculty   = htmlspecialchars($tent['faculty_name']);
            $location  = htmlspecialchars($tent['location']);
            $color     = htmlspecialchars($tent['faculty_color'] ?: '#6a0dad');
            $rating    = $tent['avg_rating'] > 0 ? $tent['avg_rating'] : '—';
            // Cor do texto: claro para cores escuras, escuro para cores claras
            $lightColors = ['#E9C46A', '#F4A261'];
            $textColor = in_array($tent['faculty_color'], $lightColors) ? '#111' : '#fff';
        ?>
        <tr data-name="<?= strtolower($acronym . ' ' . $faculty) ?>" data-hours="<?= $openHour ?>">
          <td>
            <?php if ($tent['image']): ?>
              <img src="../../<?= htmlspecialchars(str_replace('\\', '/', $tent['image'])) ?>"
                  alt="<?= $acronym ?>"
                  style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid <?= $color ?>;">
            <?php else: ?>
              <div class="tbl-avatar"
                  style="background:<?= $color ?>;color:<?= $textColor ?>;font-size:<?= strlen($acronym) > 4 ? '0.55rem' : '0.6rem' ?>">
                <?= $acronym ?>
              </div>
            <?php endif; ?>
          </td>
          <td><span class="tbl-name"><?= $acronym ?></span></td>
          <td><span class="tbl-local"><?= $faculty ?></span></td>
          <td><span class="tbl-date"><i class="bi bi-clock me-1"></i><?= $openDisp ?> – <?= $closeDisp ?></span></td>
          <td><span class="tbl-local"><i class="bi bi-geo-alt me-1"></i><?= $location ?></span></td>
          <td><span class="tbl-rating"><i class="bi bi-star-fill"></i> <?= $rating ?></span></td>
          <td>
            <?php if ($tent['state']): ?>
              <span class="state-badge state-active"><i class="bi bi-check-lg"></i> Ativo</span>
            <?php else: ?>
              <span class="state-badge state-inactive"><i class="bi bi-x-lg"></i> Inativo</span>
            <?php endif; ?>
          </td>
          <td class="tbl-actions">
            <a href="../tent_detail.php?id=<?= $tent['id'] ?>" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="edit_tent.php?id=<?= $tent['id'] ?>" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <?php if ($tent['state']): ?>
              <a href="manage_tents.php?delete_id=<?= $tent['id'] ?>" class="tbl-btn tbl-btn-del" title="Desativar">
                <i class="bi bi-x-lg"></i>
              </a>
            <?php else: ?>
              <a href="manage_tents.php?restore_id=<?= $tent['id'] ?>" class="tbl-btn tbl-btn-restore" title="Ativar">
                <i class="bi bi-check-lg"></i>
              </a>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div class="manage-table-footer">
      <span id="tableCount"><?= count($tents) ?> barraca<?= count($tents) !== 1 ? 's' : '' ?></span>
    </div>
  </div>
 
</div>
 
<?php include '../../includes/footer.php'; ?>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function filterTable() {
  const search = document.getElementById('searchInput').value.toLowerCase();
  const hours  = document.getElementById('filterHours').value;
  const rows   = document.querySelectorAll('#tentTable tbody tr');
  let visible  = 0;
 
  rows.forEach(row => {
    const name      = row.dataset.name;
    const rowHours  = row.dataset.hours;
    const matchSearch = name.includes(search);
    const matchHours  = !hours || rowHours === hours;
    const show = matchSearch && matchHours;
    row.style.display = show ? '' : 'none';
    if (show) visible++;
  });
 
  document.getElementById('tableCount').textContent =
    visible + ' barraca' + (visible !== 1 ? 's' : '');
}
</script>
</body>
</html>
