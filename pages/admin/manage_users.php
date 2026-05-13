<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerir Utilizadores – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>
 
<?php include '../../includes/header.php'; ?>
 
<!-- Breadcrumb -->
<div class="admin-breadcrumb">
  <div class="container">
    <span><a href="dashboard.php" class="admin-bc-link"><i class="bi bi-shield-lock me-1"></i>Dashboard</a> <span class="admin-bc-sep">/</span> Gerir Utilizadores</span>
    <span class="admin-badge">Admin</span>
  </div>
</div>
 
<div class="container" style="padding: 2.5rem 0 4rem;">
 
  <!-- Page header -->
  <div class="dash-welcome">
    <div>
      <h1 class="dash-title"><i class="bi bi-people-fill me-2" style="color:#6a0dad"></i>Gerir Utilizadores</h1>
      <p class="dash-subtitle">Consulta, edita e remove utilizadores registados na plataforma.</p>
    </div>
  </div>
 
  <!-- Toolbar -->
  <div class="manage-toolbar">
    <div class="manage-search">
      <i class="bi bi-search"></i>
      <input type="text" placeholder="Pesquisar por nome ou email..." id="searchInput" oninput="filterTable()">
    </div>
    <div class="manage-filters">
      <select id="filterRole" onchange="filterTable()" class="manage-select">
        <option value="">Todos os roles</option>
        <option value="estudante">Estudante</option>
        <option value="administrador">Administrador</option>
      </select>
    </div>
  </div>
 
  <!-- Table -->
  <div class="manage-table-wrap">
    <table class="manage-table" id="userTable">
      <thead>
        <tr>
          <th style="width:48px"></th>
          <th>Nome</th>
          <th>Email</th>
          <th>Role</th>
          <th>Registado em</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <tr data-name="ana silva ana.silva@fe.up.pt" data-role="administrador">
          <td><div class="tbl-avatar" style="background:#6a0dad">AS</div></td>
          <td><span class="tbl-name">Ana Silva</span></td>
          <td><span class="tbl-local">ana.silva@fe.up.pt</span></td>
          <td><span class="role-badge role-admin">Administrador</span></td>
          <td><span class="tbl-local">12 Jan 2026</span></td>
          <td class="tbl-actions">
            <a href="manage_users.php?action=view&id=1" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Ana Silva')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="joão ferreira joao.ferreira@fl.up.pt" data-role="estudante">
          <td><div class="tbl-avatar" style="background:#457B9D">JF</div></td>
          <td><span class="tbl-name">João Ferreira</span></td>
          <td><span class="tbl-local">joao.ferreira@fl.up.pt</span></td>
          <td><span class="role-badge role-student">Estudante</span></td>
          <td><span class="tbl-local">3 Fev 2026</span></td>
          <td class="tbl-actions">
            <a href="manage_users.php?action=view&id=2" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('João Ferreira')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="mariana costa mariana.costa@med.up.pt" data-role="estudante">
          <td><div class="tbl-avatar" style="background:#2A9D8F">MC</div></td>
          <td><span class="tbl-name">Mariana Costa</span></td>
          <td><span class="tbl-local">mariana.costa@med.up.pt</span></td>
          <td><span class="role-badge role-student">Estudante</span></td>
          <td><span class="tbl-local">15 Fev 2026</span></td>
          <td class="tbl-actions">
            <a href="manage_users.php?action=view&id=3" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Mariana Costa')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="rui pereira rui.pereira@econ.up.pt" data-role="estudante">
          <td><div class="tbl-avatar" style="background:#E9C46A;color:#111">RP</div></td>
          <td><span class="tbl-name">Rui Pereira</span></td>
          <td><span class="tbl-local">rui.pereira@econ.up.pt</span></td>
          <td><span class="role-badge role-student">Estudante</span></td>
          <td><span class="tbl-local">20 Fev 2026</span></td>
          <td class="tbl-actions">
            <a href="manage_users.php?action=view&id=4" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Rui Pereira')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="carla lopes carla.lopes@fc.up.pt" data-role="estudante">
          <td><div class="tbl-avatar" style="background:#8338EC">CL</div></td>
          <td><span class="tbl-name">Carla Lopes</span></td>
          <td><span class="tbl-local">carla.lopes@fc.up.pt</span></td>
          <td><span class="role-badge role-student">Estudante</span></td>
          <td><span class="tbl-local">1 Mar 2026</span></td>
          <td class="tbl-actions">
            <a href="manage_users.php?action=view&id=5" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Carla Lopes')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="pedro santos pedro.santos@direito.up.pt" data-role="administrador">
          <td><div class="tbl-avatar" style="background:#E63946">PS</div></td>
          <td><span class="tbl-name">Pedro Santos</span></td>
          <td><span class="tbl-local">pedro.santos@direito.up.pt</span></td>
          <td><span class="role-badge role-admin">Administrador</span></td>
          <td><span class="tbl-local">5 Mar 2026</span></td>
          <td class="tbl-actions">
            <a href="manage_users.php?action=view&id=6" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Pedro Santos')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="inês monteiro ines.monteiro@artes.up.pt" data-role="estudante">
          <td><div class="tbl-avatar" style="background:#F4A261;color:#111">IM</div></td>
          <td><span class="tbl-name">Inês Monteiro</span></td>
          <td><span class="tbl-local">ines.monteiro@artes.up.pt</span></td>
          <td><span class="role-badge role-student">Estudante</span></td>
          <td><span class="tbl-local">10 Mar 2026</span></td>
          <td class="tbl-actions">
            <a href="manage_users.php?action=view&id=7" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Inês Monteiro')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-name="andré vieira andre.vieira@fe.up.pt" data-role="estudante">
          <td><div class="tbl-avatar" style="background:#06A77D">AV</div></td>
          <td><span class="tbl-name">André Vieira</span></td>
          <td><span class="tbl-local">andre.vieira@fe.up.pt</span></td>
          <td><span class="role-badge role-student">Estudante</span></td>
          <td><span class="tbl-local">18 Abr 2026</span></td>
          <td class="tbl-actions">
            <a href="manage_users.php?action=view&id=8" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('André Vieira')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
      </tbody>
    </table>
    <div class="manage-table-footer">
      <span id="tableCount">8 utilizadores</span>
    </div>
  </div>
</div>
 
<!-- Delete modal -->
<div class="modal-overlay" id="deleteModal">
  <div class="modal-box">
    <div class="modal-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
    <h3>Eliminar Utilizador</h3>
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
  const role   = document.getElementById('filterRole').value;
  const rows   = document.querySelectorAll('#userTable tbody tr');
  let visible  = 0;
  rows.forEach(row => {
    const name     = row.dataset.name;
    const rowRole  = row.dataset.role;
    const matchSearch = name.includes(search);
    const matchRole   = !role || rowRole === role;
    const show = matchSearch && matchRole;
    row.style.display = show ? '' : 'none';
    if (show) visible++;
  });
  document.getElementById('tableCount').textContent = visible + ' utilizador' + (visible !== 1 ? 'es' : '');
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