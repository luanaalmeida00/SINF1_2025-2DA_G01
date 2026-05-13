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
 
<?php include '../../includes/header.php'; ?>
 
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
    <a href="manage_faculties.php?action=create" class="btn-roxo"><i class="bi bi-plus-lg me-2"></i>Nova Faculdade</a>
  </div>
 
  <!-- Toolbar -->
  <div class="manage-toolbar">
    <div class="manage-search">
      <i class="bi bi-search"></i>
      <input type="text" placeholder="Pesquisar faculdade..." id="searchInput" oninput="filterTable()">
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
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <tr data-name="feup faculdade de engenharia">
          <td><div class="tbl-avatar" style="background:#0055A5;font-size:0.6rem">FEUP</div></td>
          <td><span class="tbl-name">FEUP</span></td>
          <td><span class="tbl-local">Faculdade de Engenharia</span></td>
          <td><span class="faculty-color-dot" style="background:#0055A5"></span><span class="tbl-local">#0055A5</span></td>
          <td><span class="tbl-count">1 barraca</span></td>
          <td class="tbl-actions">
            <a href="manage_faculties.php?action=edit&id=1" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('FEUP')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="fbaup faculdade de belas artes">
          <td><div class="tbl-avatar" style="background:#E63946;font-size:0.55rem">FBAUP</div></td>
          <td><span class="tbl-name">FBAUP</span></td>
          <td><span class="tbl-local">Faculdade de Belas Artes</span></td>
          <td><span class="faculty-color-dot" style="background:#E63946"></span><span class="tbl-local">#E63946</span></td>
          <td><span class="tbl-count">1 barraca</span></td>
          <td class="tbl-actions">
            <a href="manage_faculties.php?action=edit&id=2" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('FBAUP')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="fmup faculdade de medicina">
          <td><div class="tbl-avatar" style="background:#2A9D8F;font-size:0.6rem">FMUP</div></td>
          <td><span class="tbl-name">FMUP</span></td>
          <td><span class="tbl-local">Faculdade de Medicina</span></td>
          <td><span class="faculty-color-dot" style="background:#2A9D8F"></span><span class="tbl-local">#2A9D8F</span></td>
          <td><span class="tbl-count">1 barraca</span></td>
          <td class="tbl-actions">
            <a href="manage_faculties.php?action=edit&id=3" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('FMUP')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="fdup faculdade de direito">
          <td><div class="tbl-avatar" style="background:#E9C46A;color:#111;font-size:0.6rem">FDUP</div></td>
          <td><span class="tbl-name">FDUP</span></td>
          <td><span class="tbl-local">Faculdade de Direito</span></td>
          <td><span class="faculty-color-dot" style="background:#E9C46A"></span><span class="tbl-local">#E9C46A</span></td>
          <td><span class="tbl-count">1 barraca</span></td>
          <td class="tbl-actions">
            <a href="manage_faculties.php?action=edit&id=4" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('FDUP')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="flup faculdade de letras">
          <td><div class="tbl-avatar" style="background:#8338EC;font-size:0.6rem">FLUP</div></td>
          <td><span class="tbl-name">FLUP</span></td>
          <td><span class="tbl-local">Faculdade de Letras</span></td>
          <td><span class="faculty-color-dot" style="background:#8338EC"></span><span class="tbl-local">#8338EC</span></td>
          <td><span class="tbl-count">1 barraca</span></td>
          <td class="tbl-actions">
            <a href="manage_faculties.php?action=edit&id=5" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('FLUP')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="fep faculdade de economia">
          <td><div class="tbl-avatar" style="background:#F4A261;color:#111;font-size:0.65rem">FEP</div></td>
          <td><span class="tbl-name">FEP</span></td>
          <td><span class="tbl-local">Faculdade de Economia</span></td>
          <td><span class="faculty-color-dot" style="background:#F4A261"></span><span class="tbl-local">#F4A261</span></td>
          <td><span class="tbl-count">1 barraca</span></td>
          <td class="tbl-actions">
            <a href="manage_faculties.php?action=edit&id=6" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('FEP')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="fcup faculdade de ciências">
          <td><div class="tbl-avatar" style="background:#457B9D;font-size:0.6rem">FCUP</div></td>
          <td><span class="tbl-name">FCUP</span></td>
          <td><span class="tbl-local">Faculdade de Ciências</span></td>
          <td><span class="faculty-color-dot" style="background:#457B9D"></span><span class="tbl-local">#457B9D</span></td>
          <td><span class="tbl-count">1 barraca</span></td>
          <td class="tbl-actions">
            <a href="manage_faculties.php?action=edit&id=7" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('FCUP')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="icbas instituto biomédico">
          <td><div class="tbl-avatar" style="background:#06A77D;font-size:0.55rem">ICBAS</div></td>
          <td><span class="tbl-name">ICBAS</span></td>
          <td><span class="tbl-local">Instituto Biomédico</span></td>
          <td><span class="faculty-color-dot" style="background:#06A77D"></span><span class="tbl-local">#06A77D</span></td>
          <td><span class="tbl-count">1 barraca</span></td>
          <td class="tbl-actions">
            <a href="manage_faculties.php?action=edit&id=8" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('ICBAS')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
      </tbody>
    </table>
    <div class="manage-table-footer">
      <span id="tableCount">8 faculdades</span>
    </div>
  </div>
</div>
 
<!-- Delete modal -->
<div class="modal-overlay" id="deleteModal">
  <div class="modal-box">
    <div class="modal-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
    <h3>Eliminar Faculdade</h3>
    <p>Tens a certeza que queres eliminar <strong id="deleteTarget"></strong>? Esta ação irá remover também a barraca associada.</p>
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
  const rows   = document.querySelectorAll('#facultyTable tbody tr');
  let visible  = 0;
  rows.forEach(row => {
    const name = row.dataset.name;
    const show = name.includes(search);
    row.style.display = show ? '' : 'none';
    if (show) visible++;
  });
  document.getElementById('tableCount').textContent = visible + ' faculdade' + (visible !== 1 ? 's' : '');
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