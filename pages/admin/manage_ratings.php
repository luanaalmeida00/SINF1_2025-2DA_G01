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
      <p class="dash-subtitle">Consulta e remove avaliações feitas pelos utilizadores a eventos e barracas.</p>
    </div>
  </div>
 
  <!-- Stats -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(233,196,106,0.12);color:#E9C46A"><i class="bi bi-star-fill"></i></div>
        <div><div class="stat-value">284</div><div class="stat-label">Total</div></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(106,13,173,0.15);color:#6a0dad"><i class="bi bi-calendar-event"></i></div>
        <div><div class="stat-value">172</div><div class="stat-label">A eventos</div></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(42,157,143,0.12);color:#2A9D8F"><i class="bi bi-house-door"></i></div>
        <div><div class="stat-value">112</div><div class="stat-label">A barracas</div></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(233,196,106,0.12);color:#E9C46A"><i class="bi bi-bar-chart"></i></div>
        <div><div class="stat-value">4.2</div><div class="stat-label">Média geral</div></div>
      </div>
    </div>
  </div>
 
  <!-- Toolbar -->
  <div class="manage-toolbar">
    <div class="manage-search">
      <i class="bi bi-search"></i>
      <input type="text" placeholder="Pesquisar por utilizador ou evento..." id="searchInput" oninput="filterTable()">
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
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <tr data-name="joão ferreira noite heavy metal metallica" data-type="evento" data-stars="5">
          <td><div class="tbl-avatar" style="background:#457B9D">JF</div></td>
          <td><span class="tbl-name">João Ferreira</span></td>
          <td><span class="tbl-local">Noite Heavy Metal – Metallica</span></td>
          <td><span class="tbl-tag">Evento</span></td>
          <td><span class="rating-stars-display">
            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
            <span>5</span></span>
          </td>
          <td><span class="tbl-local">3 Mai 2026</span></td>
          <td class="tbl-actions">
            <a href="../../pages/rating.php?id=1" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('avaliação de João Ferreira')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="ana silva barraca feup" data-type="barraca" data-stars="4">
          <td><div class="tbl-avatar" style="background:#6a0dad">AS</div></td>
          <td><span class="tbl-name">Ana Silva</span></td>
          <td><span class="tbl-local">Barraca FEUP</span></td>
          <td><span class="tbl-tag">Barraca</span></td>
          <td><span class="rating-stars-display">
            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i>
            <span>4</span></span>
          </td>
          <td><span class="tbl-local">3 Mai 2026</span></td>
          <td class="tbl-actions">
            <a href="../../pages/rating.php?id=2" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('avaliação de Ana Silva')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="rui pereira serenata monumental" data-type="evento" data-stars="4">
          <td><div class="tbl-avatar" style="background:#E9C46A;color:#111">RP</div></td>
          <td><span class="tbl-name">Rui Pereira</span></td>
          <td><span class="tbl-local">Serenata Monumental</span></td>
          <td><span class="tbl-tag">Evento</span></td>
          <td><span class="rating-stars-display">
            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
            <span>4.5</span></span>
          </td>
          <td><span class="tbl-local">3 Mai 2026</span></td>
          <td class="tbl-actions">
            <a href="../../pages/rating.php?id=3" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('avaliação de Rui Pereira')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="carla lopes concerto de abertura mc melody" data-type="evento" data-stars="3">
          <td><div class="tbl-avatar" style="background:#8338EC">CL</div></td>
          <td><span class="tbl-name">Carla Lopes</span></td>
          <td><span class="tbl-local">Concerto de Abertura – MC Melody</span></td>
          <td><span class="tbl-tag">Evento</span></td>
          <td><span class="rating-stars-display">
            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i><i class="bi bi-star"></i>
            <span>3</span></span>
          </td>
          <td><span class="tbl-local">3 Mai 2026</span></td>
          <td class="tbl-actions">
            <a href="../../pages/rating.php?id=3" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('avaliação de Carla Lopes')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="mariana costa barraca fmup" data-type="barraca" data-stars="5">
          <td><div class="tbl-avatar" style="background:#2A9D8F">MC</div></td>
          <td><span class="tbl-name">Mariana Costa</span></td>
          <td><span class="tbl-local">Barraca FMUP</span></td>
          <td><span class="tbl-tag">Barraca</span></td>
          <td><span class="rating-stars-display">
            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
            <span>5</span></span>
          </td>
          <td><span class="tbl-local">2 Mai 2026</span></td>
          <td class="tbl-actions">
            <a href="../../pages/rating.php?id=4" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('avaliação de Mariana Costa')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="andré vieira cortejo académico" data-type="evento" data-stars="5">
          <td><div class="tbl-avatar" style="background:#06A77D">AV</div></td>
          <td><span class="tbl-name">André Vieira</span></td>
          <td><span class="tbl-local">Cortejo Académico</span></td>
          <td><span class="tbl-tag">Evento</span></td>
          <td><span class="rating-stars-display">
            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
            <span>5</span></span>
          </td>
          <td><span class="tbl-local">2 Mai 2026</span></td>
          <td class="tbl-actions">
            <a href="../../pages/rating.php?id=5" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('avaliação de André Vieira')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="inês monteiro barraca flup" data-type="barraca" data-stars="4">
          <td><div class="tbl-avatar" style="background:#F4A261;color:#111">IM</div></td>
          <td><span class="tbl-name">Inês Monteiro</span></td>
          <td><span class="tbl-local">Barraca FLUP</span></td>
          <td><span class="tbl-tag">Barraca</span></td>
          <td><span class="rating-stars-display">
            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i>
            <span>4</span></span>
          </td>
          <td><span class="tbl-local">1 Mai 2026</span></td>
          <td class="tbl-actions">
            <a href="../../pages/rating.php?id=6" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('avaliação de Inês Monteiro')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="pedro santos missa da bênção das pastas" data-type="evento" data-stars="4">
          <td><div class="tbl-avatar" style="background:#E63946">PS</div></td>
          <td><span class="tbl-name">Pedro Santos</span></td>
          <td><span class="tbl-local">Missa da Bênção das Pastas</span></td>
          <td><span class="tbl-tag">Evento</span></td>
          <td><span class="rating-stars-display">
            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i>
            <span>4</span></span>
          </td>
          <td><span class="tbl-local">1 Mai 2026</span></td>
          <td class="tbl-actions">
            <a href="../../pages/rating.php?id=7" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('avaliação de Pedro Santos')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
      </tbody>
    </table>
    <div class="manage-table-footer">
      <span id="tableCount">8 avaliações</span>
    </div>
  </div>
</div>
 
<!-- Delete modal -->
<div class="modal-overlay" id="deleteModal">
  <div class="modal-box">
    <div class="modal-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
    <h3>Eliminar Avaliação</h3>
    <p>Tens a certeza que queres eliminar a <strong id="deleteTarget"></strong>? Esta ação não pode ser desfeita.</p>
    <div class="modal-actions">
      <button class="btn-outline-r" onclick="closeModal()">Cancelar</button>
      <button class="btn-danger">Eliminar</button>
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
  const rows   = document.querySelectorAll('#ratingTable tbody tr');
  let visible  = 0;
  rows.forEach(row => {
    const name      = row.dataset.name;
    const rowType   = row.dataset.type;
    const rowStars  = row.dataset.stars;
    const matchSearch = name.includes(search);
    const matchType   = !type  || rowType  === type;
    const matchStars  = !stars || rowStars === stars;
    const show = matchSearch && matchType && matchStars;
    row.style.display = show ? '' : 'none';
    if (show) visible++;
  });
  document.getElementById('tableCount').textContent = visible + ' avaliação' + (visible !== 1 ? 'ões' : '');
}
function confirmDelete(name) {
  document.getElementById('deleteTarget').textContent = name;
  document.getElementById('deleteModal').classList.add('active');
}
function closeModal() {
  document.getElementById('deleteModal').classList.remove('active');
}
</script>
</body>
</html>