<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerir Eventos – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>
 
<?php 
include '../../includes/db.php';        
include '../../includes/bll_events.php'; 
include '../../includes/header.php'; 
$events = getAllEventsForTable($pdo); 

if (isset($_GET['delete_id'])) {
    $deleteId = (int) $_GET['delete_id'];
    if ($deleteId > 0) {
        setEventState($pdo, $deleteId, 0);
    }
    header('Location: manage_events.php');
    exit;
}

if (isset($_GET['restore_id'])) {
    $restoreId = (int) $_GET['restore_id'];
    if ($restoreId > 0) {
        setEventState($pdo, $restoreId, 1);
    }
    header('Location: manage_events.php');
    exit;
}
?>
 
<!-- Breadcrumb -->
<div class="admin-breadcrumb">
  <div class="container">
    <span><a href="http://localhost/SINF/SINF1_queima_das_fitas/pages/admin/dashboard.php" class="admin-bc-link"><i class="bi bi-shield-lock me-1"></i>Dashboard</a> <span class="admin-bc-sep">/</span> Gerir Eventos</span>
    <span class="admin-badge">Admin</span>
  </div>
</div>
 
<div class="container" style="padding: 2.5rem 0 4rem;">
 
  <!-- Page header -->
  <div class="dash-welcome">
    <div>
      <h1 class="dash-title"><i class="bi bi-calendar-event me-2" style="color:#6a0dad"></i>Gerir Eventos</h1>
      <p class="dash-subtitle">Cria, edita e remove eventos do programa do festival.</p>
    </div>
    <a href="http://localhost/SINF/SINF1_queima_das_fitas/pages/admin/new_event.php" class="btn-roxo"><i class="bi bi-plus-lg me-2"></i>Novo Evento</a>
  </div>
 
  <!-- Filters + search -->
  <div class="manage-toolbar">
    <div class="manage-search">
      <i class="bi bi-search"></i>
      <input type="text" placeholder="Pesquisar evento..." id="searchInput" oninput="filterTable()">
    </div>
    <div class="manage-filters">
      <select id="filterType" onchange="filterTable()" class="manage-select">
        <option value="">Todos os tipos</option>
        <?php foreach (getEventTypes($pdo) as $type): ?>
          <option value="<?= $type['id'] ?>">
              <?= htmlspecialchars($type['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <select id="filterDay" onchange="filterTable()" class="manage-select">
        <option value="">Todos os dias</option>
        <?php foreach (getEventDays($pdo) as $day):
            // "2026-05-03" → "3 Mai" para mostrar e filtrar
            $label = date('j M', strtotime($day['day']));
            // Traduzir o mês de inglês para português
            $label = str_replace(
                ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
                ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'],
                $label
            );
        ?>
            <option value="<?= $label ?>"><?= $label ?></option>
        <?php endforeach; ?>
    </select>
    </div>
  </div>
 
  <!-- Table -->
  <div class="manage-table-wrap">
    <table class="manage-table" id="eventTable">
      <thead>
        <tr>
          <th>Tipo</th>
          <th>Nome</th>
          <th>Data & Hora</th>
          <th>Local</th>
          <th>Estado</th>
          <th>Rating</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php
        // Mapa de tipo_id → classes CSS
        $typeCssClass = [
            1 => ['class' => 'tipo-ceremonia', 'label' => 'Cerimónia'],
            2 => ['class' => 'tipo-concerto',  'label' => 'Concerto'],
            3 => ['class' => 'tipo-cultural',  'label' => 'Cultural'],
        ];

        // Tradução dos meses
        $monthMap = [
            'Jan'=>'Jan','Feb'=>'Fev','Mar'=>'Mar','Apr'=>'Abr',
            'May'=>'Mai','Jun'=>'Jun','Jul'=>'Jul','Aug'=>'Ago',
            'Sep'=>'Set','Oct'=>'Out','Nov'=>'Nov','Dec'=>'Dez'
        ];

        foreach (getAllEventsForTable($pdo) as $ev):
            $dt       = new DateTime($ev['date_time']);
            $dayLabel = str_replace(array_keys($monthMap), array_values($monthMap), $dt->format('j M'));
            $hour     = $dt->format('H\hi');
            $typeId   = (int) $ev['event_type_id'];
            $css      = $typeCssClass[$typeId] ?? ['class' => 'tipo-cultural', 'label' => $ev['type_name']];
            $rating   = $ev['avg_rating'] > 0 ? $ev['avg_rating'] : '—';
            $name     = htmlspecialchars($ev['name']);
            $location = htmlspecialchars($ev['location']);
        ?>
        <tr data-type="<?= $typeId ?>" data-day="<?= $dayLabel ?>">
            <td><span class="evento-tipo <?= $css['class'] ?>"><?= $css['label'] ?></span></td>
            <td><span class="tbl-name"><?= $name ?></span></td>
            <td><span class="tbl-date"><i class="bi bi-calendar3 me-1"></i><?= $dayLabel ?> · <?= $hour ?></span></td>
            <td><span class="tbl-local"><i class="bi bi-geo-alt me-1"></i><?= $location ?></span></td>
            <td>
                <?php if ($ev['state']): ?>
                    <span class="state-badge state-active"><i class="bi bi-check-lg"></i> Ativo</span>
                <?php else: ?>
                    <span class="state-badge state-inactive"><i class="bi bi-x-lg"></i> Inativo</span>
                <?php endif; ?>
            </td>
            <td><span class="tbl-rating"><i class="bi bi-star-fill"></i> <?= $rating ?></span></td>
            <td class="tbl-actions">
                <a href="../event_detail.php?id=<?= $ev['id'] ?>" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
                <a href="edit_event.php?id=<?= $ev['id'] ?>" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
                <?php if ($ev['state']): ?>
                    <a href="manage_events.php?delete_id=<?= $ev['id'] ?>" class="tbl-btn tbl-btn-del" title="Desativar">
                        <i class="bi bi-x-lg"></i>
                    </a>
                <?php else: ?>
                    <a href="manage_events.php?restore_id=<?= $ev['id'] ?>" class="tbl-btn tbl-btn-restore" title="Ativar">
                        <i class="bi bi-check-lg"></i>
                    </a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div class="manage-table-footer">
      <span id="tableCount"><?= count($events) ?> eventos</span>
    </div>
  </div>
</div>
 
 
<?php include '../../includes/footer.php'; ?>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function filterTable() {
  const search = document.getElementById('searchInput').value.toLowerCase();
  const type   = document.getElementById('filterType').value;
  const day    = document.getElementById('filterDay').value;
  const rows   = document.querySelectorAll('#eventTable tbody tr');
  let visible  = 0;
  rows.forEach(row => {
    const name     = row.querySelector('.tbl-name').textContent.toLowerCase();
    const rowType  = row.dataset.type;
    const rowDay   = row.dataset.day;
    const matchSearch = name.includes(search);
    const matchType   = !type || rowType === type;
    const matchDay    = !day  || rowDay  === day;
    const show = matchSearch && matchType && matchDay;
    row.style.display = show ? '' : 'none';
    if (show) visible++;
  });
  document.getElementById('tableCount').textContent = visible + ' evento' + (visible !== 1 ? 's' : '');
}
 
</script>
</body>
</html>