<?php
include_once 'db.php';
include_once 'dal_user.php';

/* ── Funções existentes (inalteradas) ── */

/* Verifica se o utilizador existe e a password está correta */
function loginUser(string $email, string $password): array|false {
    global $pdo;
    $user = db_getUserByEmail($pdo, $email);
    if ($user && $password == $user['password']) {
        return $user;
    }
    return false;
}

/* Verifica se o email já existe na base de dados */
function emailJaExiste(string $email): bool {
    global $pdo;
    return db_getUserByEmail($pdo, $email) !== false;
}

/* Regista um novo utilizador na base de dados */
function registarUser(string $name, string $email, string $password): void {
    global $pdo;
    db_createUser($pdo, $name, $email, $password);
}

/* Vai buscar todos os utilizadores para a tabela do dashboard */
function getAllUsersForTable(PDO $pdo): array {
    return db_getAllUsers($pdo);
}

/* Ativa ou desactiva um utilizador */
function setUserState(PDO $pdo, int $id, int $state): void {
    db_setUserState($pdo, $id, $state);
}

/* Muda o role de um utilizador */
function setUserRole(PDO $pdo, int $id, int $roleId): void {
    db_setUserRole($pdo, $id, $roleId);
}

/* Verifica se o formulário foi submetido e trata o registo */
function processarRegisto(): array {
    if (
        empty($_POST['name']) ||
        empty($_POST['email']) ||
        empty($_POST['password']) ||
        empty($_POST['password_confirm'])
    ) {
        return ['erro' => '', 'sucesso' => ''];
    }
    if ($_POST['password'] !== $_POST['password_confirm']) {
        return ['erro' => 'As passwords não coincidem.', 'sucesso' => ''];
    }
    if (emailJaExiste($_POST['email'])) {
        return ['erro' => 'Este email já está registado.', 'sucesso' => ''];
    }
    registarUser($_POST['name'], $_POST['email'], $_POST['password']);
    return ['erro' => '', 'sucesso' => 'Conta criada com sucesso! Podes fazer login agora.'];
}

/* ── Handlers ── */

/* Trata os handlers de estado e promoção e redireciona */
function handleUserActions(PDO $pdo): void {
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
    if (isset($_GET['promote_id'])) {
        $id = (int) $_GET['promote_id'];
        if ($id > 0) setUserRole($pdo, $id, 1);
        header('Location: manage_users.php');
        exit;
    }
}

/* ── Render HTML ── */

/* Gera as iniciais de um nome */
function userInitials(string $name): string {
    $words = explode(' ', trim($name));
    $i = strtoupper(substr($words[0], 0, 1));
    if (isset($words[1])) $i .= strtoupper(substr($words[1], 0, 1));
    return $i;
}

/* Paleta de cores para avatares */
function getUserAvatarColors(): array {
    return ['#6a0dad','#457B9D','#E63946','#2A9D8F','#8338EC','#F4A261','#06A77D','#E9C46A'];
}

/* Gera o HTML do avatar (foto ou iniciais) de um utilizador */
function renderUserAvatar(array $u, string $color): string {
    $name = htmlspecialchars($u['name']);
    if (!empty($u['profile_pic'])) {
        return '<img src="../../' . htmlspecialchars(str_replace('\\', '/', $u['profile_pic'])) . '"
                     alt="' . $name . '"
                     style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid ' . $color . ';">';
    }
    return '<div class="tbl-avatar" style="background:' . $color . '">' . userInitials($u['name']) . '</div>';
}

/* Gera o HTML do badge de role */
function renderUserRoleBadge(array $u): string {
    $name = htmlspecialchars($u['name']);
    if ($u['role_id'] == 1) {
        return '<span class="role-badge role-admin"><i class="bi bi-shield-lock me-1"></i>Administrador</span>';
    }
    return '<span class="role-badge role-student" style="cursor:pointer"
                  onclick="confirmPromote(' . $u['id'] . ', \'' . $name . '\')"
                  title="Clica para promover a Administrador">
              <i class="bi bi-person me-1"></i>Estudante
            </span>';
}

/* Gera o HTML do badge de estado */
function renderUserStateBadge(int $state): string {
    return $state
        ? '<span class="state-badge state-active"><i class="bi bi-check-lg"></i> Ativo</span>'
        : '<span class="state-badge state-inactive"><i class="bi bi-x-lg"></i> Inativo</span>';
}

/* Gera o HTML dos botões de acção */
function renderUserActions(array $u): string {
    $toggle = $u['state']
        ? '<a href="manage_users.php?delete_id='  . $u['id'] . '" class="tbl-btn tbl-btn-del"     title="Desativar"><i class="bi bi-x-lg"></i></a>'
        : '<a href="manage_users.php?restore_id=' . $u['id'] . '" class="tbl-btn tbl-btn-restore" title="Ativar"><i class="bi bi-check-lg"></i></a>';
    return '
        <a href="../user_detail.php?id=' . $u['id'] . '" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
        ' . $toggle;
}

/* Gera as opções do select de países (para filtros) */
function renderCountryOptions(array $users): string {
    $roles = array_unique(array_column($users, 'role_name'));
    sort($roles);
    $html = '<option value="">Todos os roles</option>';
    $html .= '<option value="Administrador">Administrador</option>';
    $html .= '<option value="Estudante">Estudante</option>';
    return $html;
}

/* Gera o HTML de todas as linhas da tabela de utilizadores */
function renderUserRows(array $users): string {
    $colors = getUserAvatarColors();
    $html   = '';
    foreach ($users as $i => $u) {
        $color = $colors[$i % count($colors)];
        $name  = htmlspecialchars($u['name']);
        $email = htmlspecialchars($u['email']);
        $html .= '
        <tr data-name="'  . strtolower($u['name'] . ' ' . $u['email']) . '"
            data-role="'  . htmlspecialchars($u['role_name'])           . '"
            data-state="' . $u['state']                                 . '">
          <td>' . renderUserAvatar($u, $color) . '</td>
          <td><span class="tbl-name">'  . $name  . '</span></td>
          <td><span class="tbl-local">' . $email . '</span></td>
          <td>' . renderUserRoleBadge($u)        . '</td>
          <td>' . renderUserStateBadge($u['state']) . '</td>
          <td class="tbl-actions">' . renderUserActions($u) . '</td>
        </tr>';
    }
    return $html;
}

/* Gera o rodapé com a contagem */
function renderUserCount(array $users): string {
    $total = count($users);
    return $total . ' utilizador' . ($total !== 1 ? 'es' : '');
}
?>