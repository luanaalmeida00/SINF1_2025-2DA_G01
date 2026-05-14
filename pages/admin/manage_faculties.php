<?php
include '../../includes/db.php';
include '../../includes/bll_faculties.php';
include '../../includes/header.php';

if (isset($_GET['delete_id'])) {
    $id = (int) $_GET['delete_id'];
    if ($id > 0) setFacultyState($pdo, $id, 0);
    header('Location: manage_faculties.php');
    exit;
}
if (isset($_GET['restore_id'])) {
    $id = (int) $_GET['restore_id'];
    if ($id > 0) setFacultyState($pdo, $id, 1);
    header('Location: manage_faculties.php');
    exit;
}

$faculties = getAllFacultiesForTable($pdo);

// Cores claras que precisam de texto escuro
$lightColors = ['#E9C46A', '#F4A261', '#FFFFFF', '#FFD700'];
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerir Faculdades – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>

<!-- Breadcrumb -->
<div class="admin-breadcrumb">
  <div class="container">
    <span><a href="dashboard.php" class="admin-bc-link"><i class="bi bi-shield-lock me-1"></i>Dashboard</a> <span class="admin-bc-sep">/</span> Gerir Faculdades</span>
    <span class="admin-badge">Admin</span>
  </div>
</div>

<div class="container" style="padding: 2.5rem 0 4rem;">

  <!-- Page header -->
  <div class="dash-welcome">
    <div>
      <h1 class="dash-title"><i class="bi bi-building me-2" style="color:#2A9D8F"></i>Gerir Faculdades</h1>
      <p class="dash-subtitle">Cria, edita e remove faculdades associadas ao festival.</p>
    </div>
    <a href="new_faculty.php" class="btn-roxo"><i class="bi bi-plus-lg me-2"></i>Nova Faculdade</a>
  </div>

  <!-- Toolbar -->
  <div class="manage-toolbar">
    <div class="manage-search">
      <i class="bi bi-search"></i>
      <input type="text" placeholder="Pesquisar faculdade..." id="searchInput" oninput="filterTable()">
    </div>
    <div class="manage-filters">
      <select id="filterState" onchange="filterTable()" class="manage-select">
        <option value="">Todos os estados</option>
        <option value="1">Ativa</option>
        <option value="0">Inativa</option>
      </select>
    </div>
  </div>

  <!-- Table -->
  <div class="manage-table-wrap">
    <table class="manage-table" id="facultyTable">
      <thead>
        <tr>
          <th style="width:48px"></th>
          <th>Sigla</th>
          <th>Nome</th>
          <th>Cor</th>
          <th>Barracas</th>
          <th>Estado</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($faculties as $f):
          $color     = htmlspecialchars($f['color'] ?: '#6a0dad');
          $textColor = in_array($f['color'], $lightColors) ? '#111' : '#fff';
          $acronym   = htmlspecialchars($f['acronym']);
          $name      = htmlspecialchars($f['name']);
          $fontSize  = strlen($f['acronym']) > 4 ? '0.55rem' : '0.6rem';
        ?>
        <tr data-name="<?= strtolower($f['acronym'] . ' ' . $f['name']) ?>"
            data-state="<?= $f['state'] ?>">
          <td>
            <div class="tbl-avatar"
                 style="background:<?= $color ?>;color:<?= $textColor ?>;font-size:<?= $fontSize ?>">
              <?= $acronym ?>
            </div>
          </td>
          <td><span class="tbl-name"><?= $acronym ?></span></td>
          <td><span class="tbl-local"><?= $name ?></span></td>
          <td>
            <?php if ($f['color']): ?>
              <span class="faculty-color-dot" style="background:<?= $color ?>"></span>
              <span class="tbl-local"><?= $color ?></span>
            <?php else: ?>
              <span class="tbl-local" style="color:#555">—</span>
            <?php endif; ?>
          </td>
          <td>
            <span class="tbl-count">
              <?= $f['tent_count'] ?> barraca<?= $f['tent_count'] != 1 ? 's' : '' ?>
            </span>
          </td>
          <td>
            <?php if ($f['state']): ?>
              <span class="state-badge state-active"><i class="bi bi-check-lg"></i> Ativa</span>
            <?php else: ?>
              <span class="state-badge state-inactive"><i class="bi bi-x-lg"></i> Inativa</span>
            <?php endif; ?>
          </td>
          <td class="tbl-actions">
            <a href="edit_faculty.php?id=<?= $f['id'] ?>" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <?php if ($f['state']): ?>
              <a href="manage_faculties.php?delete_id=<?= $f['id'] ?>" class="tbl-btn tbl-btn-del" title="Desativar"><i class="bi bi-x-lg"></i></a>
            <?php else: ?>
              <a href="manage_faculties.php?restore_id=<?= $f['id'] ?>" class="tbl-btn tbl-btn-restore" title="Ativar"><i class="bi bi-check-lg"></i></a>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div class="manage-table-footer">
      <span id="tableCount"><?= count($faculties) ?> faculdade<?= count($faculties) !== 1 ? 's' : '' ?></span>
    </div>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function filterTable() {
  const search = document.getElementById('searchInput').value.toLowerCase();
  const state  = document.getElementById('filterState').value;
  const rows   = document.querySelectorAll('#facultyTable tbody tr');
  let visible  = 0;
  rows.forEach(row => {
    const matchSearch = row.dataset.name.includes(search);
    const matchState  = !state || row.dataset.state === state;
    const show = matchSearch && matchState;
    row.style.display = show ? '' : 'none';
    if (show) visible++;
  });
  document.getElementById('tableCount').textContent =
    visible + ' faculdade' + (visible !== 1 ? 's' : '');
}
</script>
</body>
</html>