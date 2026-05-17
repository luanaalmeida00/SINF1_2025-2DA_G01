<?php
include_once 'dal_artist.php';

/* Vai buscar todos os artistas para a tabela */
function getAllArtistsForTable(PDO $pdo): array {
    return db_getAllArtists($pdo);
}

/* Activa ou desactiva um artista */
function setArtistState(PDO $pdo, int $id, int $state): void {
    db_setArtistState($pdo, $id, $state);
}

/* Vai buscar um artista pelo id */
function getArtistById(PDO $pdo, int $id): array|false {
    return db_getArtistById($pdo, $id);
}

/* Vai buscar os ids dos eventos associados a um artista */
function getArtistEvents(PDO $pdo, int $artistId): array {
    return db_getArtistEventIds($pdo, $artistId);
}

/* Vai buscar todos os concertos */
function getAllConcerts(PDO $pdo): array {
    return db_getAllConcerts($pdo);
}

/* Actualiza um artista e os seus eventos associados */
function updateArtist(PDO $pdo, int $id, array $data): void {
    db_updateArtist($pdo, $id, $data);
    db_deleteArtistEvents($pdo, $id);
    foreach ($data['event_ids'] as $eventId) {
        db_insertArtistEvent($pdo, $eventId, $id);
    }
}

/* Cria um novo artista e associa os seus eventos */
function createArtist(PDO $pdo, array $data): int {
    $artistId = db_createArtist($pdo, $data);
    foreach ($data['event_ids'] as $eventId) {
        db_insertArtistEvent($pdo, $eventId, $artistId);
    }
    return $artistId;
}

/* Vai buscar os dados do artista e gera as iniciais para o avatar */
function getArtistDetail(PDO $pdo, int $id): array|false {
    $artista = db_getArtistById($pdo, $id);
    if (!$artista) return false;
    $palavras = explode(' ', $artista['name']);
    $iniciais = '';
    foreach ($palavras as $p) {
        $iniciais .= strtoupper($p[0]);
        if (strlen($iniciais) >= 2) break;
    }
    $artista['iniciais'] = $iniciais;
    return $artista;
}

/* Vai buscar os concertos do artista */
function getArtistConcerts(PDO $pdo, int $artistId): array {
    return db_getArtistConcerts($pdo, $artistId);
}

/* Valida o id e redireciona se inválido */
function validarIdArtista(int $id): void {
    if ($id <= 0) {
        header('Location: manage_artists.php');
        exit;
    }
}

/* Valida se o artista existe e redireciona se não existir */
function validarArtista(array|false $artista): void {
    if (!$artista) {
        header('Location: manage_artists.php');
        exit;
    }
}

/* Gera o HTML da mensagem de sucesso */
function renderSucesso(bool $success): string {
    if (!$success) return '';
    return '<div class="alert-feedback alert-success-feedback">
        <i class="bi bi-check-circle-fill me-2"></i>Artista atualizado com sucesso.
    </div>';
}

/* Gera o HTML das mensagens de erro */
function renderErros(array $errors): string {
    if (empty($errors)) return '';
    $msgs = implode('<br>', array_map('htmlspecialchars', $errors));
    return '<div class="alert-feedback alert-error-feedback">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>' . $msgs . '
    </div>';
}

/* Gera o HTML da imagem actual do artista */
function renderImagemArtista(array $artista): string {
    if (empty($artista['image'])) return '';
    return '<div class="mb-2">
        <img src="../../' . htmlspecialchars($artista['image']) . '"
             alt="Imagem atual" style="height:60px;border-radius:4px;border:1px solid #333;">
    </div>';
}

/* Gera o HTML das opções de concertos para o select */
function renderOpcoesConcertos(array $concerts, array $artistEventIds): string {
    $html = '';
    foreach ($concerts as $concert) {
        $selected = in_array($concert['id'], $artistEventIds) ? 'selected' : '';
        $html .= '<option value="' . $concert['id'] . '" ' . $selected . '>'
               . htmlspecialchars($concert['name'])
               . '</option>';
    }
    return $html;
}

/* Trata toda a lógica de edição */
function processarEdicaoArtista(PDO $pdo, int $id): array {
    $artista        = getArtistById($pdo, $id);
    $artistEventIds = getArtistEvents($pdo, $id);
    $errors         = [];
    $success        = false;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name      = trim($_POST['name']      ?? '');
        $genre     = trim($_POST['genre']     ?? '');
        $country   = trim($_POST['country']   ?? '');
        $biography = trim($_POST['biography'] ?? '');
        $eventIds  = array_filter(array_map('intval', (array)($_POST['event_ids'] ?? [])));

        if ($name === '')    $errors[] = 'O nome é obrigatório.';
        if ($country === '') $errors[] = 'O país é obrigatório.';

        $image = $artista['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext       = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $newName   = 'artist_' . $id . '_' . time() . '.' . $ext;
            $uploadDir = '../../images/artists/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $newName)) {
                $image = 'images/artists/' . $newName;
            } else {
                $errors[] = 'Erro ao fazer upload da imagem.';
            }
        }

        if (empty($errors)) {
            updateArtist($pdo, $id, [
                'name'      => $name,
                'genre'     => $genre,
                'country'   => $country,
                'biography' => $biography,
                'image'     => $image,
                'event_ids' => $eventIds,
            ]);
            $artista        = getArtistById($pdo, $id);
            $artistEventIds = getArtistEvents($pdo, $id);
            $success        = true;
        }
    }

    return [
        'errors'         => $errors,
        'success'        => $success,
        'artista'        => $artista,
        'artistEventIds' => $artistEventIds,
    ];
}

/* Gera o HTML do avatar do artista na página de detalhe */
function renderArtistDetailAvatar(array $artista): string {
    if (!empty($artista['image'])) {
        return '<img src="../' . htmlspecialchars($artista['image']) . '" class="artista-avatar-grande-img">';
    }
    return '<div class="artista-avatar-grande">' . htmlspecialchars($artista['iniciais']) . '</div>';
}

/* Gera o HTML do cabeçalho hero do artista */
function renderArtistDetailHero(array $artista): string {
    return '
    <div class="row align-items-center g-4">
      <div class="col-md-3 text-center">
        ' . renderArtistDetailAvatar($artista) . '
      </div>
      <div class="col-md-9">
        <p style="color:#6a0dad;font-size:0.8rem;text-transform:uppercase;letter-spacing:0.15em">
          ' . htmlspecialchars($artista['country']) . '
        </p>
        <h1 style="font-size:2.5rem;font-weight:bold;">' . htmlspecialchars($artista['name']) . '</h1>
        <span class="evento-tipo tipo-concerto">' . htmlspecialchars($artista['genre']) . '</span>
        <p class="mt-3" style="color:#aaa;max-width:600px;">
          ' . htmlspecialchars($artista['biography']) . '
        </p>
      </div>
    </div>';
}

/* Gera o HTML dos cartões de concertos do artista */
function renderArtistConcertCards(array $concertos): string {
    if (empty($concertos)) {
        return '<p style="color:#aaa">Sem concertos associados a este artista.</p>';
    }
    $html = '<div class="row g-3">';
    foreach ($concertos as $concerto) {
        $html .= '
        <div class="col-md-6">
          <a href="event_detail.php?id=' . $concerto['id'] . '" class="evento-card">
            <span class="evento-tipo tipo-concerto">Concerto</span>
            <div class="evento-data">
              <i class="bi bi-calendar3 me-1"></i>
              ' . date('d M · H\hi', strtotime($concerto['date_time'])) . '
            </div>
            <div class="evento-nome">' . htmlspecialchars($concerto['name']) . '</div>
            <div class="evento-local">
              <i class="bi bi-geo-alt me-1"></i>' . htmlspecialchars($concerto['location']) . '
            </div>
          </a>
        </div>';
    }
    $html .= '</div>';
    return $html;
}

/* Vai buscar todos os artistas com primeiro concerto para a listagem pública */
function getArtistas(PDO $pdo): array {
    return db_getArtistas($pdo);
}

/* Gera as iniciais de um nome (máx. 2 chars) */
function artistInitials(string $name): string {
    $words = explode(' ', trim($name));
    return substr(implode('', array_map(fn($w) => strtoupper($w[0]), $words)), 0, 2);
}

/* Gera o HTML do avatar na listagem (foto ou iniciais) */
function renderArtistListAvatar(array $a): string {
    if (!empty($a['image'])) {
        return '<img src="../' . htmlspecialchars(str_replace('\\', '/', $a['image'])) . '"
                     alt="' . htmlspecialchars($a['name']) . '"
                     style="width:56px;height:56px;border-radius:50%;object-fit:cover;flex-shrink:0">';
    }
    return '<div class="avatar">' . artistInitials($a['name']) . '</div>';
}

/* Gera as estatísticas da listagem de artistas */
function renderArtistStats(array $artistas): string {
    $total     = count($artistas);
    $paises    = count(array_unique(array_column($artistas, 'country')));
    $portugues = count(array_filter($artistas, fn($a) => $a['country'] === 'Portugal'));
    return '
    <div class="row g-3">
      <div class="col-6 col-md-3"><div class="stat-num">' . $total     . '</div><div class="stat-lbl">Artistas</div></div>
      <div class="col-6 col-md-3"><div class="stat-num">' . $paises    . '</div><div class="stat-lbl">Países</div></div>
      <div class="col-6 col-md-3"><div class="stat-num">' . $portugues . '</div><div class="stat-lbl">Portugueses</div></div>
      <div class="col-6 col-md-3"><div class="stat-num">21</div><div class="stat-lbl">Concertos</div></div>
    </div>';
}

/* Gera o HTML de todas as cards de artistas */
function renderArtistCards(array $artistas): string {
    $html = '';
    foreach ($artistas as $a) {
        $generoData = strtolower($a['genre'] ?? '');
        $paisData   = strtolower($a['country'] ?? '') === 'portugal' ? 'pt' : '';
        $nomeData   = strtolower($a['name']);
        $concertos  = $a['concert_count'] ?? 0;

        $html .= '
        <div class="col-12 col-sm-6 col-lg-4 artista-col"
             data-genero="' . htmlspecialchars($generoData) . '"
             data-pais="'   . $paisData . '"
             data-nome="'   . htmlspecialchars($nomeData) . '">
          <div class="lista-card">
            <div class="d-flex align-items-center gap-3 mb-3">
              ' . renderArtistListAvatar($a) . '
              <div>
                <div class="card-nome">' . htmlspecialchars($a['name'])    . '</div>
                <div class="card-sub">'  . htmlspecialchars($a['genre'])   . '</div>
                <div class="card-pais">' . htmlspecialchars($a['country']) . '</div>
              </div>
            </div>
            ' . (!empty($a['primeiro_concerto']) ? '
            <div class="card-data"><i class="bi bi-calendar3 me-1"></i>'
                . date('d M', strtotime($a['primeiro_concerto'])) . ' · '
                . htmlspecialchars($a['palco']) . '</div>' : '') . '
            <div class="d-flex justify-content-between align-items-center mt-3">
              <small style="color:#555"><i class="bi bi-music-note-beamed me-1"></i>'
                . $concertos . ' concerto' . ($concertos != 1 ? 's' : '') . '</small>
              <a href="artist_detail.php?id=' . $a['id'] . '" class="btn-ver">Ver Detalhes</a>
            </div>
          </div>
        </div>';
    }
    return $html;
}
/* Vai buscar todos os artistas com primeiro concerto */
function getArtistas(PDO $pdo): array {
    return db_getArtistas($pdo);
}

/* Trata o handler de estado (activar/desactivar) */
function handleArtistState(PDO $pdo): void {
    isset($_GET['delete_id'])  && setArtistState($pdo, (int)$_GET['delete_id'],  0);
    isset($_GET['restore_id']) && setArtistState($pdo, (int)$_GET['restore_id'], 1);
    (isset($_GET['delete_id']) || isset($_GET['restore_id'])) && header('Location: manage_artists.php') && exit();
}

/* Gera as iniciais de um nome */
function initials(string $name): string {
    $words = explode(' ', trim($name));
    $i = strtoupper(substr($words[0], 0, 1));
    isset($words[1]) && $i .= strtoupper(substr($words[1], 0, 1));
    return $i;
}

/* Devolve a paleta de cores para avatares */
function getAvatarColors(): array {
    return ['#6a0dad','#457B9D','#E63946','#2A9D8F','#8338EC','#F4A261','#06A77D','#E9C46A'];
}

/* Gera o HTML das opções de países para o select */
function renderOpcoesCountries(array $artists): string {
    $countries = array_unique(array_column($artists, 'country'));
    sort($countries);
    $html = '<option value="">Todos os países</option>';
    foreach ($countries as $c) {
        $html .= '<option value="' . htmlspecialchars($c) . '">' . htmlspecialchars($c) . '</option>';
    }
    return $html;
}

/* Gera o HTML do avatar do artista */
function renderAvatarArtistTable(array $a, string $color): string {
    if (!empty($a['image'])) {
        return '<img src="../../' . htmlspecialchars(str_replace('\\', '/', $a['image'])) . '"
                alt="' . htmlspecialchars($a['name']) . '"
                style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid ' . $color . ';">';
    }
    return '<div class="tbl-avatar" style="background:' . $color . '">' . initials($a['name']) . '</div>';
}

/* Gera o HTML do badge de estado */
function renderStateBadge(int $state): string {
    return $state
        ? '<span class="state-badge state-active"><i class="bi bi-check-lg"></i> Ativo</span>'
        : '<span class="state-badge state-inactive"><i class="bi bi-x-lg"></i> Inativo</span>';
}

/* Gera o HTML dos botões de acção */
function renderArtistActions(array $a): string {
    $toggle = $a['state']
        ? '<a href="manage_artists.php?delete_id='  . $a['id'] . '" class="tbl-btn tbl-btn-del"     title="Desativar"><i class="bi bi-x-lg"></i></a>'
        : '<a href="manage_artists.php?restore_id=' . $a['id'] . '" class="tbl-btn tbl-btn-restore" title="Ativar"><i class="bi bi-check-lg"></i></a>';
    return '
        <a href="../artist_detail.php?id=' . $a['id'] . '" class="tbl-btn tbl-btn-view" title="Ver"><i class="bi bi-eye"></i></a>
        <a href="edit_artist.php?id='     . $a['id'] . '" class="tbl-btn tbl-btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
        ' . $toggle;
}

/* Gera o HTML de todas as linhas da tabela */
function renderArtistRows(array $artists): string {
    $colors = getAvatarColors();
    $html   = '';
    foreach ($artists as $i => $a) {
        $color   = $colors[$i % count($colors)];
        $html   .= '
        <tr data-name="'    . strtolower($a['name'])           . '"
            data-country="' . strtolower($a['country'] ?? '')  . '"
            data-state="'   . $a['state']                      . '">
          <td>' . renderAvatarArtistTable($a, $color) . '</td>
          <td><span class="tbl-name">'  . htmlspecialchars($a['name'])           . '</span></td>
          <td><span class="tbl-tag">'   . htmlspecialchars($a['genre']   ?? '—') . '</span></td>
          <td><span class="tbl-local">' . htmlspecialchars($a['country'] ?? '—') . '</span></td>
          <td><span class="tbl-count">' . $a['event_count'] . ' evento' . ($a['event_count'] != 1 ? 's' : '') . '</span></td>
          <td>' . renderStateBadge($a['state'])   . '</td>
          <td class="tbl-actions">' . renderArtistActions($a) . '</td>
        </tr>';
    }
    return $html;
}

/* Gera o rodapé da tabela com o total de artistas */
function renderArtistCount(array $artists): string {
    $total = count($artists);
    return $total . ' artista' . ($total != 1 ? 's' : '');
}

/* Gera o HTML das opções de concertos para o formulário de criação (sem pré-seleção de BD) */
function renderOpcoesConcertosNew(array $concerts): string {
    $html = '';
    $selected = (array) ($_POST['event_ids'] ?? []);
    foreach ($concerts as $concert) {
        $sel   = in_array($concert['id'], $selected) ? 'selected' : '';
        $html .= '<option value="' . $concert['id'] . '" ' . $sel . '>'
               . htmlspecialchars($concert['name'])
               . '</option>';
    }
    return $html;
}

/* Gera o HTML do feedback de sucesso para criação */
function renderSucessoCriacao(): string {
    return '<div class="alert-feedback alert-success-feedback">
        <i class="bi bi-check-circle-fill me-2"></i>Artista criado com sucesso.
        <a href="manage_artists.php" style="color:inherit;margin-left:0.5rem;text-decoration:underline">Ver lista</a>
    </div>';
}

/* Trata toda a lógica de criação de um novo artista */
function processarCriacaoArtista(PDO $pdo): array {
    $errors  = [];
    $success = false;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name      = trim($_POST['name']      ?? '');
        $genre     = trim($_POST['genre']     ?? '');
        $country   = trim($_POST['country']   ?? '');
        $biography = trim($_POST['biography'] ?? '');
        $eventIds  = array_filter(array_map('intval', (array) ($_POST['event_ids'] ?? [])));

        if ($name === '')    $errors[] = 'O nome é obrigatório.';
        if ($country === '') $errors[] = 'O país é obrigatório.';

        $image = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext       = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $newName   = 'artist_' . time() . '.' . $ext;
            $uploadDir = '../../images/artists/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $newName)) {
                $image = 'images/artists/' . $newName;
            } else {
                $errors[] = 'Erro ao fazer upload da imagem.';
            }
        }

        if (empty($errors)) {
            createArtist($pdo, [
                'name'      => $name,
                'genre'     => $genre,
                'country'   => $country,
                'biography' => $biography,
                'image'     => $image,
                'event_ids' => $eventIds,
            ]);
            $success = true;
        }
    }

    return ['errors' => $errors, 'success' => $success];
}
?>