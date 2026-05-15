<?php
include '../../includes/db.php';
include '../../includes/bll_artists.php';
include '../../includes/header.php';

// Handler de estado
if (isset($_GET['delete_id'])) {
    $id = (int) $_GET['delete_id'];
    if ($id > 0) setArtistState($pdo, $id, 0);
    header('Location: manage_artists.php');
    exit;
}
if (isset($_GET['restore_id'])) {
    $id = (int) $_GET['restore_id'];
    if ($id > 0) setArtistState($pdo, $id, 1);
    header('Location: manage_artists.php');
    exit;
}

$artists = getAllArtistsForTable($pdo);

// Gerar iniciais para o avatar
function initials(string $name): string {
    $words = explode(' ', trim($name));
    $i = strtoupper(substr($words[0], 0, 1));
    if (isset($words[1])) $i .= strtoupper(substr($words[1], 0, 1));
    return $i;
}

// Paleta de cores para avatares
$avatarColors = ['#6a0dad','#457B9D','#E63946','#2A9D8F','#8338EC','#F4A261','#06A77D','#E9C46A'];
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerir Artistas – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>

<!-- Breadcrumb -->
<div class="admin-breadcrumb">
  <div class="container">
    <span><a href="dashboard.php" class="admin-bc-link"><i class="bi bi-shield-lock me-1"></i>Dashboard</a> <span class="admin-bc-sep">/</span> Gerir Artistas</span>
    <span class="admin-badge">Admin</span>
  </div>
</div>

<div class="container" style="padding: 2.5rem 0 4rem;">

  <!-- Page header -->
  <div class="dash-welcome">
    <div>
      <h1 class="dash-title"><i class="bi bi-music-note-list me-2" style="color:#E63946"></i>Gerir Artistas</h1>
      <p class="dash-subtitle">Cria, edita e remove artistas associados ao festival.</p>
    </div>
    <a href="new_artist.php" class="btn-roxo"><i class="bi bi-plus-lg me-2"></i>Novo Artista</a>
  </div>

  <!-- Filters + search -->
  <div class="manage-toolbar">
    <div class="manage-search">
      <i class="bi bi-search"></i>
      <input type="text" placeholder="Pesquisar artista..." id="searchInput" oninput="filterTable()">
    </div>
    <div class="manage-filters">
      <select id="filterCountry" onchange="filterTable()" class="manage-select">
        <option value="">Todos os países</option>
        <?php
        $countries = array_unique(array_column($artists, 'country'));
        sort($countries);
        foreach ($countries as $c): ?>
          <option value="<?= htmlspecialchars($c) ?>"><?= htmlspecialchars($c) ?></option>
        <?php endforeach; ?>
      </select>
      <select id="filterState" onchange="filterTable()" class="manage-select">
        <option value="">Todos os estados</option>
        <option value="1">Ativo</option>
        <option value="0">Inativo</option>
      </select>
    </div>
  </div>

  <!-- Table -->
  <div class="manage-table-wrap">
    <table class="manage-table" id="artistTable">
      <thead>
        <tr>
          <th style="width:48px"></th>
          <th>Nome</th>
          <th>Género</th>
          <th>País</th>
          <th>Eventos</th>
          <th>Estado</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($artists as $i => $a):
          $color = $avatarColors[$i % count($avatarColors)];
          $name  = htmlspecialchars($a['name']);
          $genre = htmlspecialchars($a['genre'] ?? '—');
          $country = htmlspecialchars($a['country'] ?? '—');
        ?>
        <tr data-name="<?= strtolower($a['name']) ?>"
            data-country="<?= strtolower($a['country'] ?? '') ?>"
            data-state="<?= $a['state'] ?>">
          <td>
            <?php if (!empty($a['image'])): ?>
                <img src="../../<?= htmlspecialchars(str_replace('\\', '/', $a['image'])) ?>"
                    alt="<?= $name ?>"
                    style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid <?= $color ?>;">
            <?php else: ?>
                <div class="tbl-avatar" style="background:<?= $color ?>"><?= initials($a['name']) ?></div>
            <?php endif; ?>
            </td>
          <td><span class="tbl-name"><?= $name ?></span></td>
          <td><span class="tbl-tag"><?= $genre ?></span></td>
          <td><span class="tbl-local"><?= $country ?></span></td>
          <td><span class="tbl-count"><?= $a['event_count'] ?> evento<?= $a['event_count'] != 1 ? 's' : '' ?></span></td>
          <td>
            <?php if ($a['state']): ?>
              <span class="state-badge state-active"><i class="bi bi-check-lg"></i> Ativo</span>
            <?php else: ?>
              <span class="state-badge state-inactive"><i class="bi bi-x-lg"></i> Inativo</span>
            <?php endif; ?>
          </td>
          <td class="tbl-actions">
            <a href="../artist_detail.php?id=<?= $a['id'] ?>" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="edit_artist.php?id=<?= $a['id'] ?>" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <?php if ($a['state']): ?>
              <a href="manage_artists.php?delete_id=<?= $a['id'] ?>" class="tbl-btn tbl-btn-del" title="Desativar"><i class="bi bi-x-lg"></i></a>
            <?php else: ?>
              <a href="manage_artists.php?restore_id=<?= $a['id'] ?>" class="tbl-btn tbl-btn-restore" title="Ativar"><i class="bi bi-check-lg"></i></a>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div class="manage-table-footer">
      <span id="tableCount"><?= count($artists) ?> artista<?= count($artists) != 1 ? 's' : '' ?></span>
    </div>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function filterTable() {
  const search  = document.getElementById('searchInput').value.toLowerCase();
  const country = document.getElementById('filterCountry').value.toLowerCase();
  const state   = document.getElementById('filterState').value;
  const rows    = document.querySelectorAll('#artistTable tbody tr');
  let visible   = 0;
  rows.forEach(row => {
    const matchSearch  = row.dataset.name.includes(search);
    const matchCountry = !country || row.dataset.country.includes(country);
    const matchState   = !state   || row.dataset.state === state;
    const show = matchSearch && matchCountry && matchState;
    row.style.display = show ? '' : 'none';
    if (show) visible++;
  });
  document.getElementById('tableCount').textContent =
    visible + ' artista' + (visible !== 1 ? 's' : '');
}
</script>
</body>
</html>