<?php
include_once 'dal_tent.php';

/* Vai buscar todas as barracas para a tabela */
function getAllTentsForTable(PDO $pdo): array {
    return db_getAllTents($pdo);
}

/* Vai buscar todas as barracas com dados da faculdade e campos pré-calculados */
function getBarracas(PDO $pdo): array {
    $barracas = db_getBarracas($pdo);
    $claras = ['#E9C46A', '#F4A261'];
    foreach ($barracas as &$b) {
        $b['cor_texto']    = in_array($b['color'], $claras) ? '#111' : '#fff';
        $b['opening_fmt']  = substr($b['opening_time'], 0, 5);
        $b['closing_fmt']  = substr($b['closing_time'], 0, 5);
    }
    return $barracas;
}

/* Vai buscar uma barraca pelo id para edição */
function getTentById(PDO $pdo, int $id): array|false {
    return db_getTentByIdForEdit($pdo, $id);
}

/* Vai buscar todas as faculdades */
function getAllFaculties(PDO $pdo): array {
    return db_getAllFaculties($pdo);
}

/* Activa ou desactiva uma barraca */
function setTentState(PDO $pdo, int $id, int $state): void {
    db_setTentState($pdo, $id, $state);
}

/* Cria uma nova barraca */
function createTent(PDO $pdo, array $data): int {
    return db_createTent($pdo, $data);
}

/* Actualiza uma barraca */
function updateTent(PDO $pdo, int $id, array $data): void {
    db_updateTent($pdo, $id, $data);
}

/* Vai buscar os dados completos de uma barraca para a página de detalhe */
function getTentDetail(PDO $pdo, int $id): array|false {
    return db_getTentById($pdo, $id);
}

/* Vai buscar os eventos da barraca e define o badge de cada um */
function getTentEventsWithBadge(PDO $pdo, int $tentId): array {
    $eventos = db_getTentEvents($pdo, $tentId);
    foreach ($eventos as &$evento) {
        $badge_class = 'tipo-cultural';
        if ($evento['event_type_id'] == 2) $badge_class = 'tipo-concerto';
        if ($evento['event_type_id'] == 1) $badge_class = 'tipo-ceremonia';
        $evento['badge_class'] = $badge_class;
    }
    return $eventos;
}

/* Vai buscar o rating da barraca */
function getTentRating(PDO $pdo, int $tentId): array {
    return db_getTentRating($pdo, $tentId);
}

/* Valida o id e redireciona se inválido */
function validarIdTent(int $id): void {
    if ($id <= 0) {
        header('Location: manage_tents.php');
        exit;
    }
}

/* Valida se a barraca existe e redireciona se não existir */
function validarTent(array|false $tent): void {
    if (!$tent) {
        header('Location: manage_tents.php');
        exit;
    }
}

/* Gera o HTML da mensagem de sucesso */
function renderSucessoTent(bool $success): string {
    if (!$success) return '';
    return '<div class="alert-feedback alert-success-feedback">
        <i class="bi bi-check-circle-fill me-2"></i>Barraca atualizada com sucesso.
    </div>';
}

/* Gera o HTML das mensagens de erro */
function renderErrosTent(array $errors): string {
    if (empty($errors)) return '';
    $msgs = implode('<br>', array_map('htmlspecialchars', $errors));
    return '<div class="alert-feedback alert-error-feedback">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>' . $msgs . '
    </div>';
}

/* Gera o HTML da imagem actual da barraca */
function renderImagemTent(array $tent): string {
    if (empty($tent['image'])) return '';
    return '<div class="mb-2">
        <img src="../../' . htmlspecialchars($tent['image']) . '"
             alt="Imagem atual" style="height:60px;border-radius:4px;border:1px solid #333;">
    </div>';
}

/* Gera o HTML das opções de faculdades para o select */
function renderOpcoesFaculdades(array $faculties, int $selectedId): string {
    $html = '<option value="">-- Selecionar --</option>';
    foreach ($faculties as $faculty) {
        $selected = $faculty['id'] == $selectedId ? 'selected' : '';
        $html .= '<option value="' . $faculty['id'] . '" ' . $selected . '>'
               . htmlspecialchars($faculty['acronym']) . ' – '
               . htmlspecialchars($faculty['name'])
               . '</option>';
    }
    return $html;
}

/* Trata toda a lógica de edição da barraca */
function processarEdicaoTent(PDO $pdo, int $id): array {
    $tent    = getTentById($pdo, $id);
    $errors  = [];
    $success = false;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name         = trim($_POST['name']         ?? '');
        $description  = trim($_POST['description']  ?? '');
        $location     = trim($_POST['location']      ?? '');
        $faculty_id   = (int)($_POST['faculty_id']   ?? 0);
        $opening_time = trim($_POST['opening_time']  ?? '');
        $closing_time = trim($_POST['closing_time']  ?? '');

        if ($name === '')         $errors[] = 'O nome é obrigatório.';
        if ($location === '')     $errors[] = 'A localização é obrigatória.';
        if ($faculty_id <= 0)     $errors[] = 'Seleciona uma faculdade.';
        if ($opening_time === '') $errors[] = 'A hora de abertura é obrigatória.';
        if ($closing_time === '') $errors[] = 'A hora de encerramento é obrigatória.';

        $image = $tent['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext       = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $newName   = 'tent_' . $id . '_' . time() . '.' . $ext;
            $uploadDir = '../../images/tents/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $newName)) {
                $image = 'images/tents/' . $newName;
            } else {
                $errors[] = 'Erro ao fazer upload da imagem.';
            }
        }

        if (empty($errors)) {
            updateTent($pdo, $id, [
                'name'         => $name,
                'description'  => $description,
                'location'     => $location,
                'faculty_id'   => $faculty_id,
                'opening_time' => $opening_time . ':00',
                'closing_time' => $closing_time . ':00',
                'image'        => $image,
            ]);
            $tent    = getTentById($pdo, $id);
            $success = true;
        }
    }

    return [
        'errors'        => $errors,
        'success'       => $success,
        'tent'          => $tent,
        'openingValue'  => substr($tent['opening_time'], 0, 5),
        'closingValue'  => substr($tent['closing_time'], 0, 5),
    ];
}

/* Renderiza a grelha de barracas */
function renderBarracasGrid(array $barracas): string {
    ob_start(); ?>
    <div class="row g-3">
      <?php foreach ($barracas as $b): ?>
      <div class="col-12 col-sm-6 col-lg-3">
        <div class="barraca-full-card">
          <div class="barraca-full-topo" style="background:<?= htmlspecialchars($b['color']) ?>;color:<?= $b['cor_texto'] ?>">
            <?= htmlspecialchars($b['acronym']) ?>
          </div>
          <div class="barraca-full-body">
            <div class="barraca-full-nome"><?= htmlspecialchars($b['name']) ?></div>
            <div class="barraca-full-meta"><i class="bi bi-clock"></i>Aberta das <?= $b['opening_fmt'] ?>h às <?= $b['closing_fmt'] ?>h</div>
            <div class="barraca-full-meta"><i class="bi bi-people"></i><?= htmlspecialchars($b['fac_name']) ?></div>
            <div class="barraca-full-meta"><i class="bi bi-geo-alt"></i><?= htmlspecialchars($b['location']) ?></div>
            <div class="barraca-full-hora"><i class="bi bi-calendar3 me-1"></i>3 a 9 de Maio · Todas as noites</div>
            <a href="tent_detail.php?id=<?= $b['id'] ?>" class="btn-detalhes">Ver Detalhes</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php return ob_get_clean();
}
?>