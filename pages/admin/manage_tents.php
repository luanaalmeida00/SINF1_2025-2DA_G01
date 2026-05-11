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
 
<?php include '../../includes/header.php'; ?>
 
<!-- Breadcrumb -->
<div class="admin-breadcrumb">
  <div class="container">
    <span><a href="http://localhost/SINF/SINF1_queima_das_fitas/pages/admin/dashboard.php" class="admin-bc-link"><i class="bi bi-shield-lock me-1"></i>Dashboard</a> <span class="admin-bc-sep">/</span> Gerir Barracas</span>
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
    <a href="manage_tents.php?action=create" class="btn-roxo"><i class="bi bi-plus-lg me-2"></i>Nova Barraca</a>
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
        <option value="19h">Abre às 19h</option>
        <option value="20h">Abre às 20h</option>
        <option value="21h">Abre às 21h</option>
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
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <tr data-name="feup faculdade de engenharia" data-hours="20h">
          <td><div class="tbl-avatar" style="background:#0055A5;font-size:0.6rem">FEUP</div></td>
          <td><span class="tbl-name">FEUP</span></td>
          <td><span class="tbl-local">Faculdade de Engenharia</span></td>
          <td><span class="tbl-date"><i class="bi bi-clock me-1"></i>20h – 4h</span></td>
          <td><span class="tbl-local"><i class="bi bi-geo-alt me-1"></i>Zona A</span></td>
          <td><span class="tbl-rating"><i class="bi bi-star-fill"></i> 4.3 <span style="color:#555">· 87</span></span></td>
          <td class="tbl-actions">
            <a href="barraca.php?id=1" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_tents.php?action=edit&id=1" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Barraca FEUP')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="fbaup faculdade de belas artes" data-hours="19h">
          <td><div class="tbl-avatar" style="background:#E63946;font-size:0.55rem">FBAUP</div></td>
          <td><span class="tbl-name">FBAUP</span></td>
          <td><span class="tbl-local">Faculdade de Belas Artes</span></td>
          <td><span class="tbl-date"><i class="bi bi-clock me-1"></i>19h – 3h</span></td>
          <td><span class="tbl-local"><i class="bi bi-geo-alt me-1"></i>Zona B</span></td>
          <td><span class="tbl-rating"><i class="bi bi-star-fill"></i> 4.1 <span style="color:#555">· 62</span></span></td>
          <td class="tbl-actions">
            <a href="barraca.php?id=2" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_tents.php?action=edit&id=2" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Barraca FBAUP')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="fmup faculdade de medicina" data-hours="21h">
          <td><div class="tbl-avatar" style="background:#2A9D8F;font-size:0.6rem">FMUP</div></td>
          <td><span class="tbl-name">FMUP</span></td>
          <td><span class="tbl-local">Faculdade de Medicina</span></td>
          <td><span class="tbl-date"><i class="bi bi-clock me-1"></i>21h – 4h</span></td>
          <td><span class="tbl-local"><i class="bi bi-geo-alt me-1"></i>Zona C</span></td>
          <td><span class="tbl-rating"><i class="bi bi-star-fill"></i> 4.5 <span style="color:#555">· 101</span></span></td>
          <td class="tbl-actions">
            <a href="barraca.php?id=3" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_tents.php?action=edit&id=3" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Barraca FMUP')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="fdup faculdade de direito" data-hours="20h">
          <td><div class="tbl-avatar" style="background:#E9C46A;color:#111;font-size:0.6rem">FDUP</div></td>
          <td><span class="tbl-name">FDUP</span></td>
          <td><span class="tbl-local">Faculdade de Direito</span></td>
          <td><span class="tbl-date"><i class="bi bi-clock me-1"></i>20h – 3h30</span></td>
          <td><span class="tbl-local"><i class="bi bi-geo-alt me-1"></i>Zona A</span></td>
          <td><span class="tbl-rating"><i class="bi bi-star-fill"></i> 3.8 <span style="color:#555">· 54</span></span></td>
          <td class="tbl-actions">
            <a href="barraca.php?id=4" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_tents.php?action=edit&id=4" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Barraca FDUP')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="flup faculdade de letras" data-hours="19h">
          <td><div class="tbl-avatar" style="background:#8338EC;font-size:0.6rem">FLUP</div></td>
          <td><span class="tbl-name">FLUP</span></td>
          <td><span class="tbl-local">Faculdade de Letras</span></td>
          <td><span class="tbl-date"><i class="bi bi-clock me-1"></i>19h30 – 3h</span></td>
          <td><span class="tbl-local"><i class="bi bi-geo-alt me-1"></i>Zona B</span></td>
          <td><span class="tbl-rating"><i class="bi bi-star-fill"></i> 4.0 <span style="color:#555">· 73</span></span></td>
          <td class="tbl-actions">
            <a href="barraca.php?id=5" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_tents.php?action=edit&id=5" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Barraca FLUP')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="fep faculdade de economia" data-hours="20h">
          <td><div class="tbl-avatar" style="background:#F4A261;color:#111;font-size:0.65rem">FEP</div></td>
          <td><span class="tbl-name">FEP</span></td>
          <td><span class="tbl-local">Faculdade de Economia</span></td>
          <td><span class="tbl-date"><i class="bi bi-clock me-1"></i>20h – 4h</span></td>
          <td><span class="tbl-local"><i class="bi bi-geo-alt me-1"></i>Zona C</span></td>
          <td><span class="tbl-rating"><i class="bi bi-star-fill"></i> 4.2 <span style="color:#555">· 90</span></span></td>
          <td class="tbl-actions">
            <a href="barraca.php?id=6" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_tents.php?action=edit&id=6" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Barraca FEP')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="fcup faculdade de ciências" data-hours="20h">
          <td><div class="tbl-avatar" style="background:#457B9D;font-size:0.6rem">FCUP</div></td>
          <td><span class="tbl-name">FCUP</span></td>
          <td><span class="tbl-local">Faculdade de Ciências</span></td>
          <td><span class="tbl-date"><i class="bi bi-clock me-1"></i>20h30 – 3h30</span></td>
          <td><span class="tbl-local"><i class="bi bi-geo-alt me-1"></i>Zona A</span></td>
          <td><span class="tbl-rating"><i class="bi bi-star-fill"></i> 3.9 <span style="color:#555">· 66</span></span></td>
          <td class="tbl-actions">
            <a href="barraca.php?id=7" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_tents.php?action=edit&id=7" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Barraca FCUP')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="icbas instituto biomedico" data-hours="21h">
          <td><div class="tbl-avatar" style="background:#06A77D;font-size:0.55rem">ICBAS</div></td>
          <td><span class="tbl-name">ICBAS</span></td>
          <td><span class="tbl-local">Instituto Biomédico</span></td>
          <td><span class="tbl-date"><i class="bi bi-clock me-1"></i>21h – 4h</span></td>
          <td><span class="tbl-local"><i class="bi bi-geo-alt me-1"></i>Zona B</span></td>
          <td><span class="tbl-rating"><i class="bi bi-star-fill"></i> 4.4 <span style="color:#555">· 79</span></span></td>
          <td class="tbl-actions">
            <a href="barraca.php?id=8" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_tents.php?action=edit&id=8" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Barraca ICBAS')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
      </tbody>
    </table>
    <div class="manage-table-footer">
      <span id="tableCount">8 barracas</span>
    </div>
  </div>
 
</div>
 
<!-- Delete confirmation modal -->
<div class="modal-overlay" id="deleteModal">
  <div class="modal-box">
    <div class="modal-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
    <h3>Eliminar Barraca</h3>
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
  const hours  = document.getElementById('filterHours').value;
  const rows   = document.querySelectorAll('#tentTable tbody tr');
  let visible  = 0;
  rows.forEach(row => {
    const name     = row.dataset.name;
    const rowHours = row.dataset.hours;
    const matchSearch = name.includes(search);
    const matchHours  = !hours || rowHours === hours;
    const show = matchSearch && matchHours;
    row.style.display = show ? '' : 'none';
    if (show) visible++;
  });
  document.getElementById('tableCount').textContent = visible + ' barraca' + (visible !== 1 ? 's' : '');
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