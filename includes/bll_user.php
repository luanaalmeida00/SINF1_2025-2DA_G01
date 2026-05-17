<?php
include_once 'db.php';
include_once 'dal_user.php';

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

    registarUser(
        $_POST['name'],
        $_POST['email'],
        $_POST['password']
    );

    return [
        'erro' => '',
        'sucesso' => 'Conta criada com sucesso! Podes fazer login agora.'
    ];
}

/* Vai buscar os dados completos de um utilizador para a página de detalhe */
function getUserDetail(int $id): array|false {
    global $pdo;
    $user = db_getUserById($pdo, $id);
    if (!$user) return false;
    $palavras = explode(' ', $user['name']);
    $iniciais = '';
    foreach ($palavras as $p) {
        $iniciais .= strtoupper($p[0]);
        if (strlen($iniciais) >= 2) break;
    }
    $user['iniciais'] = $iniciais;
    return $user;
}

/* Vai buscar a agenda de um utilizador com campos de apresentação pré-calculados */
function getUserAgenda(int $id): array {
    global $pdo;
    $monthMap = ['Jan'=>'Jan','Feb'=>'Fev','Mar'=>'Mar','Apr'=>'Abr',
                 'May'=>'Mai','Jun'=>'Jun','Jul'=>'Jul','Aug'=>'Ago',
                 'Sep'=>'Set','Oct'=>'Out','Nov'=>'Nov','Dec'=>'Dez'];
    $tipoClasse = [
        'Concerto'            => 'tipo-concerto',
        'Cerimónia Académica' => 'tipo-ceremonia',
        'Atividade Cultural'  => 'tipo-cultural',
    ];
    $items = db_getUserAgendaForDetail($pdo, $id);
    foreach ($items as &$ev) {
        $rawDate    = date('j M · H\hi', strtotime($ev['date_time']));
        $ev['day_label'] = str_replace(array_keys($monthMap), array_values($monthMap), $rawDate);
        $ev['type_css']  = $tipoClasse[$ev['type_name']] ?? 'tipo-cultural';
    }
    return $items;
}

/* Vai buscar todas as avaliações de um utilizador com campos de apresentação pré-calculados */
function getUserRatings(int $id): array {
    global $pdo;
    $monthMap = ['Jan'=>'Jan','Feb'=>'Fev','Mar'=>'Mar','Apr'=>'Abr',
                 'May'=>'Mai','Jun'=>'Jun','Jul'=>'Jul','Aug'=>'Ago',
                 'Sep'=>'Set','Oct'=>'Out','Nov'=>'Nov','Dec'=>'Dez'];
    $items = db_getUserRatings($pdo, $id);
    foreach ($items as &$r) {
        $rawDate        = date('j M Y · H\hi', strtotime($r['created_at']));
        $r['date_label'] = str_replace(array_keys($monthMap), array_values($monthMap), $rawDate);
    }
    return $items;
}

/* Renderiza o hero da página de detalhe de utilizador */
function renderUserHero(array $user): string {
    ob_start(); ?>
    <section class="hero" style="padding:50px 0 40px">
      <div class="container">
        <div class="row align-items-center g-4">
          <div class="col-md-3 text-center">
            <?php if (!empty($user['profile_pic'])): ?>
              <img src="../<?= htmlspecialchars(str_replace('\\', '/', $user['profile_pic'])) ?>"
                   class="artista-avatar-grande-img" alt="<?= htmlspecialchars($user['name']) ?>">
            <?php else: ?>
              <div class="artista-avatar-grande"><?= htmlspecialchars($user['iniciais']) ?></div>
            <?php endif; ?>
          </div>
          <div class="col-md-9">
            <div class="d-flex align-items-center gap-2 mb-1">
              <?php if ($user['role_name'] === 'Administrador'): ?>
                <span class="role-badge role-admin"><i class="bi bi-shield-lock me-1"></i>Administrador</span>
              <?php else: ?>
                <span class="role-badge role-student"><i class="bi bi-person me-1"></i>Estudante</span>
              <?php endif; ?>
              <?php if ($user['state']): ?>
                <span class="state-badge state-active"><i class="bi bi-check-lg"></i> Ativo</span>
              <?php else: ?>
                <span class="state-badge state-inactive"><i class="bi bi-x-lg"></i> Inativo</span>
              <?php endif; ?>
            </div>
            <h1 style="font-size:2.2rem;font-weight:bold;margin:0.5rem 0"><?= htmlspecialchars($user['name']) ?></h1>
            <p style="color:#6a0dad;font-size:0.85rem;margin-bottom:0.5rem">
              <i class="bi bi-envelope me-1"></i><?= htmlspecialchars($user['email']) ?>
            </p>
            <?php if ($user['faculty_name']): ?>
            <p style="color:#aaa;font-size:0.85rem;margin-bottom:0.5rem">
              <i class="bi bi-building me-1"></i><?= htmlspecialchars($user['faculty_acronym'] . ' – ' . $user['faculty_name']) ?>
            </p>
            <?php endif; ?>
            <?php if (!empty($user['bio'])): ?>
            <p style="color:#aaa;max-width:600px;margin-top:0.75rem"><?= htmlspecialchars($user['bio']) ?></p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>
    <?php return ob_get_clean();
}

/* Renderiza a agenda do utilizador */
function renderUserAgendaSection(array $agenda): string {
    ob_start();
    if (empty($agenda)): ?>
      <p style="color:#aaa">Sem eventos na agenda.</p>
    <?php else: ?>
      <div class="d-flex flex-column gap-2">
        <?php foreach ($agenda as $ev): ?>
        <a href="event_detail.php?id=<?= $ev['id'] ?>" class="evento-card">
          <span class="evento-tipo <?= $ev['type_css'] ?>"><?= htmlspecialchars($ev['type_name']) ?></span>
          <div class="evento-data"><i class="bi bi-calendar3 me-1"></i><?= $ev['day_label'] ?></div>
          <div class="evento-nome"><?= htmlspecialchars($ev['name']) ?></div>
          <div class="evento-local"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($ev['location']) ?></div>
        </a>
        <?php endforeach; ?>
      </div>
    <?php endif;
    return ob_get_clean();
}

/* Renderiza as avaliações do utilizador */
function renderUserRatingsSection(array $ratings): string {
    ob_start();
    if (empty($ratings)): ?>
      <p style="color:#aaa">Sem avaliações.</p>
    <?php else: ?>
      <div class="d-flex flex-column gap-2">
        <?php foreach ($ratings as $r): ?>
        <div class="rating-detail-card">
          <div style="padding:0.85rem 1rem">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <span style="font-weight:bold;font-size:0.88rem"><?= htmlspecialchars($r['event_name']) ?></span>
              <span class="tbl-tag"><?= $r['type'] === 'evento' ? 'Evento' : 'Barraca' ?></span>
            </div>
            <div class="rating-stars-display mb-1">
              <?php for ($s = 1; $s <= 5; $s++): ?>
                <i class="bi bi-star<?= $s <= $r['score'] ? '-fill' : '' ?>"></i>
              <?php endfor; ?>
              <span><?= $r['score'] ?> / 5</span>
            </div>
            <?php if (!empty($r['comment'])): ?>
            <div class="rating-comment-body" style="margin-top:0.5rem">"<?= htmlspecialchars($r['comment']) ?>"</div>
            <?php endif; ?>
            <div class="rating-comment-meta mt-1"><i class="bi bi-clock me-1"></i><?= $r['date_label'] ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endif;
    return ob_get_clean();
}
?>