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
 
<?php include '../../includes/header.php'; ?>
 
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
    <a href="manage_events.php?action=create" class="btn-roxo"><i class="bi bi-plus-lg me-2"></i>Novo Evento</a>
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
        <option value="concerto">Concerto</option>
        <option value="ceremonia">Cerimónia</option>
        <option value="cultural">Cultural</option>
      </select>
      <select id="filterDay" onchange="filterTable()" class="manage-select">
        <option value="">Todos os dias</option>
        <option value="3 Mai">3 Mai</option>
        <option value="4 Mai">4 Mai</option>
        <option value="5 Mai">5 Mai</option>
        <option value="6 Mai">6 Mai</option>
        <option value="7 Mai">7 Mai</option>
        <option value="8 Mai">8 Mai</option>
        <option value="9 Mai">9 Mai</option>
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
          <th>Rating</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <tr data-type="ceremonia" data-day="3 Mai">
          <td><span class="evento-tipo tipo-ceremonia">Cerimónia</span></td>
          <td><span class="tbl-name">Serenata Monumental</span></td>
          <td><span class="tbl-date"><i class="bi bi-calendar3 me-1"></i>3 Mai · 22h00</span></td>
          <td><span class="tbl-local"><i class="bi bi-geo-alt me-1"></i>Praça dos Leões</span></td>
          <td><span class="tbl-rating"><i class="bi bi-star-fill"></i> 4.5</span></td>
          <td class="tbl-actions">
            <a href="evento.php?id=1" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_events.php?action=edit&id=1" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Serenata Monumental')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-type="concerto" data-day="3 Mai">
          <td><span class="evento-tipo tipo-concerto">Concerto</span></td>
          <td><span class="tbl-name">Concerto de Abertura – MC Melody</span></td>
          <td><span class="tbl-date"><i class="bi bi-calendar3 me-1"></i>3 Mai · 23h30</span></td>
          <td><span class="tbl-local"><i class="bi bi-geo-alt me-1"></i>Parque da Cidade</span></td>
          <td><span class="tbl-rating"><i class="bi bi-star-fill"></i> 4.0</span></td>
          <td class="tbl-actions">
            <a href="evento.php?id=4" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_events.php?action=edit&id=4" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Concerto de Abertura – MC Melody')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-type="ceremonia" data-day="4 Mai">
          <td><span class="evento-tipo tipo-ceremonia">Cerimónia</span></td>
          <td><span class="tbl-name">Cortejo Académico</span></td>
          <td><span class="tbl-date"><i class="bi bi-calendar3 me-1"></i>4 Mai · 15h00</span></td>
          <td><span class="tbl-local"><i class="bi bi-geo-alt me-1"></i>Reitoria UP</span></td>
          <td><span class="tbl-rating"><i class="bi bi-star-fill"></i> 4.7</span></td>
          <td class="tbl-actions">
            <a href="evento.php?id=2" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_events.php?action=edit&id=2" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Cortejo Académico')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-type="concerto" data-day="4 Mai">
          <td><span class="evento-tipo tipo-concerto">Concerto</span></td>
          <td><span class="tbl-name">Concerto Bruno Mars</span></td>
          <td><span class="tbl-date"><i class="bi bi-calendar3 me-1"></i>4 Mai · 23h30</span></td>
          <td><span class="tbl-local"><i class="bi bi-geo-alt me-1"></i>Parque da Cidade</span></td>
          <td><span class="tbl-rating"><i class="bi bi-star-fill"></i> 4.6</span></td>
          <td class="tbl-actions">
            <a href="evento.php?id=5" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_events.php?action=edit&id=5" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Concerto Bruno Mars')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-type="concerto" data-day="5 Mai">
          <td><span class="evento-tipo tipo-concerto">Concerto</span></td>
          <td><span class="tbl-name">Noite Heavy Metal – Metallica</span></td>
          <td><span class="tbl-date"><i class="bi bi-calendar3 me-1"></i>5 Mai · 23h30</span></td>
          <td><span class="tbl-local"><i class="bi bi-geo-alt me-1"></i>Parque da Cidade</span></td>
          <td><span class="tbl-rating"><i class="bi bi-star-fill"></i> 4.8</span></td>
          <td class="tbl-actions">
            <a href="evento.php?id=6" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_events.php?action=edit&id=6" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Noite Heavy Metal – Metallica')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-type="cultural" data-day="5 Mai">
          <td><span class="evento-tipo tipo-cultural">Cultural</span></td>
          <td><span class="tbl-name">Exposição de Arte Académica</span></td>
          <td><span class="tbl-date"><i class="bi bi-calendar3 me-1"></i>5 Mai · 18h00</span></td>
          <td><span class="tbl-local"><i class="bi bi-geo-alt me-1"></i>Reitoria UP</span></td>
          <td><span class="tbl-rating"><i class="bi bi-star-fill"></i> 3.9</span></td>
          <td class="tbl-actions">
            <a href="evento.php?id=7" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_events.php?action=edit&id=7" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Exposição de Arte Académica')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-type="concerto" data-day="6 Mai">
          <td><span class="evento-tipo tipo-concerto">Concerto</span></td>
          <td><span class="tbl-name">Noite Electrónica – Daft Punk</span></td>
          <td><span class="tbl-date"><i class="bi bi-calendar3 me-1"></i>6 Mai · 23h00</span></td>
          <td><span class="tbl-local"><i class="bi bi-geo-alt me-1"></i>Parque da Cidade</span></td>
          <td><span class="tbl-rating"><i class="bi bi-star-fill"></i> 4.3</span></td>
          <td class="tbl-actions">
            <a href="evento.php?id=8" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_events.php?action=edit&id=8" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Noite Electrónica – Daft Punk')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-type="ceremonia" data-day="9 Mai">
          <td><span class="evento-tipo tipo-ceremonia">Cerimónia</span></td>
          <td><span class="tbl-name">Queima das Fitas – Encerramento</span></td>
          <td><span class="tbl-date"><i class="bi bi-calendar3 me-1"></i>9 Mai · 21h00</span></td>
          <td><span class="tbl-local"><i class="bi bi-geo-alt me-1"></i>Praça dos Leões</span></td>
          <td><span class="tbl-rating"><i class="bi bi-star-fill"></i> 4.9</span></td>
          <td class="tbl-actions">
            <a href="evento.php?id=21" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_events.php?action=edit&id=21" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Queima das Fitas – Encerramento')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
      </tbody>
    </table>
    <div class="manage-table-footer">
      <span id="tableCount">8 eventos</span>
    </div>
  </div>
</div>
 
<!-- Delete confirmation modal -->
<div class="modal-overlay" id="deleteModal">
  <div class="modal-box">
    <div class="modal-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
    <h3>Eliminar Evento</h3>
    <p>Tens a certeza que queres eliminar <strong id="deleteTarget"></strong>? Esta ação não pode ser desfeita.</p>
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