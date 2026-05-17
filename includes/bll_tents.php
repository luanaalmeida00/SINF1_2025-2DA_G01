<?php
include_once 'dal_tent.php';

/* ── Funções de dados ── */

function getAllTentsForTable(PDO $pdo): array {
    return db_getAllTents($pdo);
}

function getTentById(PDO $pdo, int $id): array|false {
    return db_getTentById($pdo, $id);
}

function setTentState(PDO $pdo, int $id, int $state): void {
    db_setTentState($pdo, $id, $state);
}

function updateTent(PDO $pdo, int $id, array $data): void {
    db_updateTent($pdo, $id, $data);
}

function createTent(PDO $pdo, array $data): int {
    return db_createTent($pdo, $data);
}

function getAllFaculties(PDO $pdo): array {
    return db_getAllFaculties($pdo);
}

/* ── Handlers ── */

/* Trata o handler de estado (activar/desactivar) e redireciona */
function handleTentState(PDO $pdo): void {
    if (isset($_GET['delete_id'])) {
        $id = (int) $_GET['delete_id'];
        if ($id > 0) setTentState($pdo, $id, 0);
        header('Location: manage_tents.php');
        exit;
    }
    if (isset($_GET['restore_id'])) {
        $id = (int) $_GET['restore_id'];
        if ($id > 0) setTentState($pdo, $id, 1);
        header('Location: manage_tents.php');
        exit;
    }
}

/* ── Lógica de formatação ── */

/* Formata uma hora "HH:MM:SS" em "20h" ou "3h30" */
function formatHour(string $time): string {
    $h = (int) substr($time, 0, 2);
    $m = substr($time, 3, 2);
    return $h . 'h' . ($m !== '00' ? $m : '');
}

/* Devolve a hora inteira para o atributo data-hours */
function tentOpenHour(string $time): int {
    return (int) substr($time, 0, 2);
}

/* Devolve a cor de texto adequada para um fundo */
function tentTextColor(string $color): string {
    return in_array($color, ['#E9C46A', '#F4A261']) ? '#111' : '#fff';
}

/* ── Render HTML ── */

/* Gera o HTML do avatar (imagem ou iniciais com cor) de uma barraca */
function renderTentAvatar(array $tent): string {
    $acronym   = htmlspecialchars($tent['faculty_acronym']);
    $color     = htmlspecialchars($tent['faculty_color'] ?: '#6a0dad');
    $textColor = tentTextColor($tent['faculty_color'] ?: '');
    $fontSize  = strlen($acronym) > 4 ? '0.55rem' : '0.6rem';

    if (!empty($tent['image'])) {
        return '<img src="../../' . htmlspecialchars(str_replace('\\', '/', $tent['image'])) . '"
                     alt="' . $acronym . '"
                     style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid ' . $color . ';">';
    }
    return '<div class="tbl-avatar"
                 style="background:' . $color . ';color:' . $textColor . ';font-size:' . $fontSize . '">'
         . $acronym . '</div>';
}

/* Gera o HTML do badge de estado */
function renderTentStateBadge(int $state): string {
    return $state
        ? '<span class="state-badge state-active"><i class="bi bi-check-lg"></i> Ativo</span>'
        : '<span class="state-badge state-inactive"><i class="bi bi-x-lg"></i> Inativo</span>';
}

/* Gera o HTML dos botões de acção */
function renderTentActions(array $tent): string {
    $toggle = $tent['state']
        ? '<a href="manage_tents.php?delete_id='  . $tent['id'] . '" class="tbl-btn tbl-btn-del"     title="Desativar"><i class="bi bi-x-lg"></i></a>'
        : '<a href="manage_tents.php?restore_id=' . $tent['id'] . '" class="tbl-btn tbl-btn-restore" title="Ativar"><i class="bi bi-check-lg"></i></a>';
    return '
        <a href="../tent_detail.php?id=' . $tent['id'] . '" class="tbl-btn tbl-btn-view"  title="Ver"><i class="bi bi-eye"></i></a>
        <a href="edit_tent.php?id='      . $tent['id'] . '" class="tbl-btn tbl-btn-edit"  title="Editar"><i class="bi bi-pencil"></i></a>
        ' . $toggle;
}

/* Gera o HTML de todas as linhas da tabela de barracas */
function renderTentRows(array $tents): string {
    $html = '';
    foreach ($tents as $tent) {
        $openHour  = tentOpenHour($tent['opening_time']);
        $openDisp  = formatHour($tent['opening_time']);
        $closeDisp = formatHour($tent['closing_time']);
        $acronym   = htmlspecialchars($tent['faculty_acronym']);
        $faculty   = htmlspecialchars($tent['faculty_name']);
        $location  = htmlspecialchars($tent['location']);
        $rating    = $tent['avg_rating'] > 0 ? $tent['avg_rating'] : '—';

        $html .= '
        <tr data-name="' . strtolower($acronym . ' ' . $faculty) . '" data-hours="' . $openHour . '">
          <td>' . renderTentAvatar($tent) . '</td>
          <td><span class="tbl-name">'  . $acronym  . '</span></td>
          <td><span class="tbl-local">' . $faculty  . '</span></td>
          <td><span class="tbl-date"><i class="bi bi-clock me-1"></i>' . $openDisp . ' – ' . $closeDisp . '</span></td>
          <td><span class="tbl-local"><i class="bi bi-geo-alt me-1"></i>' . $location . '</span></td>
          <td><span class="tbl-rating"><i class="bi bi-star-fill"></i> ' . $rating . '</span></td>
          <td>' . renderTentStateBadge($tent['state']) . '</td>
          <td class="tbl-actions">' . renderTentActions($tent) . '</td>
        </tr>';
    }
    return $html;
}

}

/* Devolve a hora inteira para o atributo data-hours */
function tentOpenHour(string $time): int {
    return (int) substr($time, 0, 2);
}

/* Devolve a cor de texto adequada para um fundo */
function tentTextColor(string $color): string {
    return in_array($color, ['#E9C46A', '#F4A261']) ? '#111' : '#fff';
}

/* ── Render HTML ── */

/* Gera o HTML do avatar (imagem ou iniciais com cor) de uma barraca */
function renderTentAvatar(array $tent): string {
    $acronym   = htmlspecialchars($tent['faculty_acronym']);
    $color     = htmlspecialchars($tent['faculty_color'] ?: '#6a0dad');
    $textColor = tentTextColor($tent['faculty_color'] ?: '');
    $fontSize  = strlen($acronym) > 4 ? '0.55rem' : '0.6rem';

    if (!empty($tent['image'])) {
        return '<img src="../../' . htmlspecialchars(str_replace('\\', '/', $tent['image'])) . '"
                     alt="' . $acronym . '"
                     style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid ' . $color . ';">';
    }
    return '<div class="tbl-avatar"
                 style="background:' . $color . ';color:' . $textColor . ';font-size:' . $fontSize . '">'
         . $acronym . '</div>';
}

/* Gera o HTML do badge de estado */
function renderTentStateBadge(int $state): string {
    return $state
        ? '<span class="state-badge state-active"><i class="bi bi-check-lg"></i> Ativo</span>'
        : '<span class="state-badge state-inactive"><i class="bi bi-x-lg"></i> Inativo</span>';
}

/* Gera o HTML dos botões de acção */
function renderTentActions(array $tent): string {
    $toggle = $tent['state']
        ? '<a href="manage_tents.php?delete_id='  . $tent['id'] . '" class="tbl-btn tbl-btn-del"     title="Desativar"><i class="bi bi-x-lg"></i></a>'
        : '<a href="manage_tents.php?restore_id=' . $tent['id'] . '" class="tbl-btn tbl-btn-restore" title="Ativar"><i class="bi bi-check-lg"></i></a>';
    return '
        <a href="../tent_detail.php?id=' . $tent['id'] . '" class="tbl-btn tbl-btn-view"  title="Ver"><i class="bi bi-eye"></i></a>
        <a href="edit_tent.php?id='      . $tent['id'] . '" class="tbl-btn tbl-btn-edit"  title="Editar"><i class="bi bi-pencil"></i></a>
        ' . $toggle;
}

/* Gera o HTML de todas as linhas da tabela de barracas */
function renderTentRows(array $tents): string {
    $html = '';
    foreach ($tents as $tent) {
        $openHour  = tentOpenHour($tent['opening_time']);
        $openDisp  = formatHour($tent['opening_time']);
        $closeDisp = formatHour($tent['closing_time']);
        $acronym   = htmlspecialchars($tent['faculty_acronym']);
        $faculty   = htmlspecialchars($tent['faculty_name']);
        $location  = htmlspecialchars($tent['location']);
        $rating    = $tent['avg_rating'] > 0 ? $tent['avg_rating'] : '—';

        $html .= '
        <tr data-name="' . strtolower($acronym . ' ' . $faculty) . '" data-hours="' . $openHour . '">
          <td>' . renderTentAvatar($tent) . '</td>
          <td><span class="tbl-name">'  . $acronym  . '</span></td>
          <td><span class="tbl-local">' . $faculty  . '</span></td>
          <td><span class="tbl-date"><i class="bi bi-clock me-1"></i>' . $openDisp . ' – ' . $closeDisp . '</span></td>
          <td><span class="tbl-local"><i class="bi bi-geo-alt me-1"></i>' . $location . '</span></td>
          <td><span class="tbl-rating"><i class="bi bi-star-fill"></i> ' . $rating . '</span></td>
          <td>' . renderTentStateBadge($tent['state']) . '</td>
          <td class="tbl-actions">' . renderTentActions($tent) . '</td>
        </tr>';
    }
    return $html;
}

/* Gera o rodapé com a contagem */
function renderTentCount(array $tents): string {
    $total = count($tents);
    return $total . ' barraca' . ($total !== 1 ? 's' : '');
}

/* Gera as opções do select de faculdades (para formulários edit/new) */
function renderFacultyOptions(PDO $pdo, int $selectedId = 0): string {
    $html = '<option value="">-- Selecionar --</option>';
    foreach (getAllFaculties($pdo) as $f) {
        $sel   = $f['id'] == $selectedId ? 'selected' : '';
        $html .= '<option value="' . $f['id'] . '" ' . $sel . '>'
               . htmlspecialchars($f['acronym']) . ' – ' . htmlspecialchars($f['name'])
               . '</option>';
    }
    return $html;
}

/* Trata toda a lógica de edição de uma barraca */
function processarEdicaoTent(PDO $pdo, int $id): array {
    $tent    = getTentById($pdo, $id);
    $errors  = [];
    $success = false;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name         = trim($_POST['name']         ?? '');
        $description  = trim($_POST['description']  ?? '');
        $location     = trim($_POST['location']      ?? '');
        $faculty_id   = (int) ($_POST['faculty_id']  ?? 0);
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

    return ['errors' => $errors, 'success' => $success, 'tent' => $tent];
}

/* Gera o HTML do feedback de sucesso para criação */
function renderSucessoCriacaoTent(): string {
    return '<div class="alert-feedback alert-success-feedback">
        <i class="bi bi-check-circle-fill me-2"></i>Barraca criada com sucesso.
        <a href="manage_tents.php" style="color:inherit;margin-left:0.5rem;text-decoration:underline">Ver lista</a>
    </div>';
}

/* Gera o HTML das mensagens de erro de barraca */
function renderErrosTent(array $errors): string {
    if (empty($errors)) return '';
    $msgs = implode('<br>', array_map('htmlspecialchars', $errors));
    return '<div class="alert-feedback alert-error-feedback">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>' . $msgs . '
    </div>';
}

/* Trata toda a lógica de criação de uma nova barraca */
function processarCriacaoTent(PDO $pdo): array {
    $errors  = [];
    $success = false;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name         = trim($_POST['name']         ?? '');
        $faculty_id   = (int) ($_POST['faculty_id'] ?? 0);
        $location     = trim($_POST['location']      ?? '');
        $opening_time = trim($_POST['opening_time']  ?? '');
        $closing_time = trim($_POST['closing_time']  ?? '');
        $description  = trim($_POST['description']   ?? '');

        if ($name === '')         $errors[] = 'O nome é obrigatório.';
        if ($faculty_id <= 0)     $errors[] = 'Seleciona uma faculdade.';
        if ($location === '')     $errors[] = 'A localização é obrigatória.';
        if ($opening_time === '') $errors[] = 'A hora de abertura é obrigatória.';
        if ($closing_time === '') $errors[] = 'A hora de encerramento é obrigatória.';

        $image = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext       = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $newName   = 'tent_' . time() . '.' . $ext;
            $uploadDir = '../../images/tents/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $newName)) {
                $image = 'images/tents/' . $newName;
            } else {
                $errors[] = 'Erro ao fazer upload da imagem.';
            }
        }

        if (empty($errors)) {
            createTent($pdo, [
                'name'         => $name,
                'faculty_id'   => $faculty_id,
                'location'     => $location,
                'opening_time' => $opening_time,
                'closing_time' => $closing_time,
                'description'  => $description,
                'image'        => $image,
            ]);
            $success = true;
        }
    }

    return ['errors' => $errors, 'success' => $success];
}
?>