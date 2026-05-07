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
 
<?php include '../../includes/header.php'; ?>
 
<!-- Breadcrumb -->
<div class="admin-breadcrumb">
  <div class="container">
    <span><a href="http://localhost/SINF/SINF1_queima_das_fitas/pages/admin/dashboard.php" class="admin-bc-link"><i class="bi bi-shield-lock me-1"></i>Dashboard</a> <span class="admin-bc-sep">/</span> Gerir Artistas</span>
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
    <a href="http://localhost/SINF/SINF1_queima_das_fitas/pages/admin/new_artist.php" class="btn-roxo"><i class="bi bi-plus-lg me-2"></i>Novo Artista</a>
  </div>
 
  <!-- Filters + search -->
  <div class="manage-toolbar">
    <div class="manage-search">
      <i class="bi bi-search"></i>
      <input type="text" placeholder="Pesquisar artista..." id="searchInput" oninput="filterTable()">
    </div>
    <div class="manage-filters">
      <select id="filterGenre" onchange="filterTable()" class="manage-select">
        <option value="">Todos os géneros</option>
        <option value="POP">POP</option>
        <option value="R&B">R&B</option>
        <option value="Metal">Metal</option>
        <option value="Electronic">Electronic</option>
        <option value="Indie">Indie</option>
      </select>
      <select id="filterCountry" onchange="filterTable()" class="manage-select">
        <option value="">Todos os países</option>
        <option value="🇺🇸">🇺🇸 EUA</option>
        <option value="🇵🇹">🇵🇹 Portugal</option>
        <option value="🇨🇦">🇨🇦 Canadá</option>
        <option value="🇫🇷">🇫🇷 França</option>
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
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <tr data-genre="POP R&B" data-country="🇺🇸">
          <td><div class="tbl-avatar" style="background:#6a0dad">BM</div></td>
          <td><span class="tbl-name">Bruno Mars</span></td>
          <td><span class="tbl-tag">POP / R&amp;B</span></td>
          <td>🇺🇸 EUA</td>
          <td><span class="tbl-count">1 evento</span></td>
          <td class="tbl-actions">
            <a href="artista.php?id=6" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_artists.php?action=edit&id=6" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Bruno Mars')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-genre="Alternative R&B" data-country="🇨🇦">
          <td><div class="tbl-avatar" style="background:#457B9D">TW</div></td>
          <td><span class="tbl-name">The Weeknd</span></td>
          <td><span class="tbl-tag">Alternative R&amp;B</span></td>
          <td>🇨🇦 Canadá</td>
          <td><span class="tbl-count">1 evento</span></td>
          <td class="tbl-actions">
            <a href="artista.php?id=10" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_artists.php?action=edit&id=10" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('The Weeknd')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-genre="Electropop" data-country="🇺🇸">
          <td><div class="tbl-avatar" style="background:#E63946">LG</div></td>
          <td><span class="tbl-name">Lady Gaga</span></td>
          <td><span class="tbl-tag">Electropop</span></td>
          <td>🇺🇸 EUA</td>
          <td><span class="tbl-count">1 evento</span></td>
          <td class="tbl-actions">
            <a href="artista.php?id=14" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_artists.php?action=edit&id=14" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Lady Gaga')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-genre="Metal" data-country="🇺🇸">
          <td><div class="tbl-avatar" style="background:#333">MT</div></td>
          <td><span class="tbl-name">Metallica</span></td>
          <td><span class="tbl-tag">Heavy Metal</span></td>
          <td>🇺🇸 EUA</td>
          <td><span class="tbl-count">1 evento</span></td>
          <td class="tbl-actions">
            <a href="artista.php?id=3" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_artists.php?action=edit&id=3" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Metallica')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-genre="Alternative POP" data-country="🇺🇸">
          <td><div class="tbl-avatar" style="background:#2A9D8F">BE</div></td>
          <td><span class="tbl-name">Billie Eilish</span></td>
          <td><span class="tbl-tag">Alternative POP</span></td>
          <td>🇺🇸 EUA</td>
          <td><span class="tbl-count">1 evento</span></td>
          <td class="tbl-actions">
            <a href="artista.php?id=7" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_artists.php?action=edit&id=7" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Billie Eilish')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-genre="Electronic" data-country="🇫🇷">
          <td><div class="tbl-avatar" style="background:#F4A261;color:#111">DP</div></td>
          <td><span class="tbl-name">Daft Punk</span></td>
          <td><span class="tbl-tag">Electronic</span></td>
          <td>🇫🇷 França</td>
          <td><span class="tbl-count">1 evento</span></td>
          <td class="tbl-actions">
            <a href="artista.php?id=16" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_artists.php?action=edit&id=16" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Daft Punk')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-genre="Metal" data-country="🇺🇸">
          <td><div class="tbl-avatar" style="background:#555">LP</div></td>
          <td><span class="tbl-name">Linkin Park</span></td>
          <td><span class="tbl-tag">Alternative Metal</span></td>
          <td>🇺🇸 EUA</td>
          <td><span class="tbl-count">1 evento</span></td>
          <td class="tbl-actions">
            <a href="artista.php?id=15" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_artists.php?action=edit&id=15" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('Linkin Park')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr data-genre="Indie" data-country="🇵🇹">
          <td><div class="tbl-avatar" style="background:#06A77D">NA</div></td>
          <td><span class="tbl-name">NAPA</span></td>
          <td><span class="tbl-tag">Indie Rock</span></td>
          <td>🇵🇹 Portugal</td>
          <td><span class="tbl-count">1 evento</span></td>
          <td class="tbl-actions">
            <a href="artista.php?id=13" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <a href="manage_artists.php?action=edit&id=13" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
            <button class="tbl-btn tbl-btn-del" title="Eliminar" onclick="confirmDelete('NAPA')"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
      </tbody>
    </table>
    <div class="manage-table-footer">
      <span id="tableCount">8 artistas</span>
    </div>
  </div>
</div>
 
<!-- Delete confirmation modal -->
<div class="modal-overlay" id="deleteModal">
  <div class="modal-box">
    <div class="modal-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
    <h3>Eliminar Artista</h3>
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
  const genre  = document.getElementById('filterGenre').value.toLowerCase();
  const country= document.getElementById('filterCountry').value;
  const rows   = document.querySelectorAll('#artistTable tbody tr');
  let visible  = 0;
  rows.forEach(row => {
    const name    = row.querySelector('.tbl-name').textContent.toLowerCase();
    const rowGenre= row.dataset.genre.toLowerCase();
    const rowCountry = row.dataset.country;
    const matchSearch  = name.includes(search);
    const matchGenre   = !genre   || rowGenre.includes(genre);
    const matchCountry = !country || rowCountry.includes(country);
    const show = matchSearch && matchGenre && matchCountry;
    row.style.display = show ? '' : 'none';
    if (show) visible++;
  });
  document.getElementById('tableCount').textContent = visible + ' artista' + (visible !== 1 ? 's' : '');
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