<?php
include '../../includes/db.php';
include '../../includes/bll_user.php';
include '../../includes/header.php';

// Handler de estado
if (isset($_GET['delete_id'])) {
    $id = (int) $_GET['delete_id'];
    if ($id > 0) setUserState($pdo, $id, 0);
    header('Location: manage_users.php');
    exit;
}
if (isset($_GET['restore_id'])) {
    $id = (int) $_GET['restore_id'];
    if ($id > 0) setUserState($pdo, $id, 1);
    header('Location: manage_users.php');
    exit;
}

// Handler de promoção a administrador
if (isset($_GET['promote_id'])) {
    $id = (int) $_GET['promote_id'];
    if ($id > 0) setUserRole($pdo, $id, 1); // 1 = Administrador
    header('Location: manage_users.php');
    exit;
}

$users = getAllUsersForTable($pdo);

function initials(string $name): string {
    $words = explode(' ', trim($name));
    $i = strtoupper(substr($words[0], 0, 1));
    if (isset($words[1])) $i .= strtoupper(substr($words[1], 0, 1));
    return $i;
}

$avatarColors = ['#6a0dad','#457B9D','#E63946','#2A9D8F','#8338EC','#F4A261','#06A77D','#E9C46A'];

?>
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
      <p class="dash-subtitle">Consulta e gere os utilizadores registados na plataforma.</p>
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
        <option value="Administrador">Administrador</option>
        <option value="Estudante">Estudante</option>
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
    <table class="manage-table" id="userTable">
      <thead>
        <tr>
          <th style="width:48px"></th>
          <th>Nome</th>
          <th>Email</th>
          <th>Role</th>
          <th>Estado</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $i => $u):
          $color    = $avatarColors[$i % count($avatarColors)];
          $name     = htmlspecialchars($u['name']);
          $email    = htmlspecialchars($u['email']);
          $isAdmin  = $u['role_id'] == 1;
        ?>
        <tr data-name="<?= strtolower($u['name'] . ' ' . $u['email']) ?>"
            data-role="<?= htmlspecialchars($u['role_name']) ?>"
            data-state="<?= $u['state'] ?>">
          <td>
            <?php if (!empty($u['profile_pic'])): ?>
                <img src="../../<?= htmlspecialchars(str_replace('\\', '/', $u['profile_pic'])) ?>"
                    alt="<?= $name ?>"
                    style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid <?= $color ?>;">
            <?php else: ?>
                <div class="tbl-avatar" style="background:<?= $color ?>"><?= initials($u['name']) ?></div>
            <?php endif; ?>
            </td>
          <td><span class="tbl-name"><?= $name ?></span></td>
          <td><span class="tbl-local"><?= $email ?></span></td>
          <td>
            <?php if ($isAdmin): ?>
              <span class="role-badge role-admin"><i class="bi bi-shield-lock me-1"></i>Administrador</span>
            <?php else: ?>
              <span class="role-badge role-student" style="cursor:pointer"
                    onclick="confirmPromote(<?= $u['id'] ?>, '<?= $name ?>')"
                    title="Clica para promover a Administrador">
                <i class="bi bi-person me-1"></i>Estudante
              </span>
            <?php endif; ?>
          </td>
          <td>
            <?php if ($u['state']): ?>
              <span class="state-badge state-active"><i class="bi bi-check-lg"></i> Ativo</span>
            <?php else: ?>
              <span class="state-badge state-inactive"><i class="bi bi-x-lg"></i> Inativo</span>
            <?php endif; ?>
          </td>
          <td class="tbl-actions">
            <a href="../user_detail.php?id=<?= $u['id'] ?>" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
            <?php if ($u['state']): ?>
                <a href="manage_users.php?delete_id=<?= $u['id'] ?>" class="tbl-btn tbl-btn-del" title="Desativar"><i class="bi bi-x-lg"></i></a>
            <?php else: ?>
                <a href="manage_users.php?restore_id=<?= $u['id'] ?>" class="tbl-btn tbl-btn-restore" title="Ativar"><i class="bi bi-check-lg"></i></a>
            <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div class="manage-table-footer">
      <span id="tableCount"><?= count($users) ?> utilizador<?= count($users) !== 1 ? 'es' : '' ?></span>
    </div>
  </div>
</div>

<!-- Promote modal -->
<div class="modal-overlay" id="promoteModal">
  <div class="modal-box">
    <div class="modal-icon" style="color:#6a0dad"><i class="bi bi-shield-lock-fill"></i></div>
    <h3>Promover a Administrador</h3>
    <p>Tens a certeza que queres tornar <strong id="promoteTarget"></strong> em Administrador? Esta ação dá acesso total ao painel de gestão.</p>
    <div class="modal-actions">
      <button class="btn-outline-r" onclick="closeModal()">Cancelar</button>
      <a id="promoteConfirmBtn" href="#" class="btn-roxo">Promover</a>
    </div>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function filterTable() {
  const search = document.getElementById('searchInput').value.toLowerCase();
  const role   = document.getElementById('filterRole').value;
  const state  = document.getElementById('filterState').value;
  const rows   = document.querySelectorAll('#userTable tbody tr');
  let visible  = 0;
  rows.forEach(row => {
    const matchSearch = row.dataset.name.includes(search);
    const matchRole   = !role  || row.dataset.role  === role;
    const matchState  = !state || row.dataset.state === state;
    const show = matchSearch && matchRole && matchState;
    row.style.display = show ? '' : 'none';
    if (show) visible++;
  });
  document.getElementById('tableCount').textContent =
    visible + ' utilizador' + (visible !== 1 ? 'es' : '');
}

function confirmPromote(id, name) {
  document.getElementById('promoteTarget').textContent = name;
  document.getElementById('promoteConfirmBtn').href = 'manage_users.php?promote_id=' + id;
  document.getElementById('promoteModal').classList.add('active');
}

function closeModal() {
  document.getElementById('promoteModal').classList.remove('active');
}
</script>
</body>
</html>