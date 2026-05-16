<?php
include_once 'dal_event.php';

/* Vai buscar todos os eventos para a tabela */
function getAllEventsForTable(PDO $pdo): array {
    return db_getAllEvents($pdo);
}

/* Vai buscar todos os eventos ordenados por data */
function getEventos(PDO $pdo): array {
    return db_getEventos($pdo);
}

/* Agrupa eventos por dia */
function agruparEventosPorDia(array $eventos): array {
    $porDia = [];
    foreach ($eventos as $ev) {
        $dia = date('Y-m-d', strtotime($ev['date_time']));
        $porDia[$dia][] = $ev;
    }
    return $porDia;
}

/* Vai buscar os tipos de evento */
function getEventTypes(PDO $pdo): array {
    return db_getEventTypes($pdo);
}

/* Vai buscar os dias com eventos */
function getEventDays(PDO $pdo): array {
    return db_getEventDays($pdo);
}

/* Vai buscar todas as barracas */
function getAllTents(PDO $pdo): array {
    return db_getAllTents($pdo);
}

/* Vai buscar um evento pelo id para edição */
function getEventById(PDO $pdo, int $id): array|false {
    return db_getEventByIdForEdit($pdo, $id);
}

/* Actualiza um evento */
function updateEvent(PDO $pdo, int $id, array $data): void {
    db_updateEvent($pdo, $id, $data);
}

/* Activa ou desactiva um evento */
function setEventState(PDO $pdo, int $id, int $state): void {
    db_setEventState($pdo, $id, $state);
}

/* Cria um novo evento */
function createEvent(PDO $pdo, array $data): int {
    return db_createEvent($pdo, $data);
}

/* Vai buscar os dados completos de um evento para a página de detalhe */
function getEventDetail(PDO $pdo, int $id): array|false {
    $evento = db_getEventById($pdo, $id);
    if (!$evento) return false;
    $badge_class = 'tipo-cultural';
    if ($evento['event_type_id'] == 2) $badge_class = 'tipo-concerto';
    if ($evento['event_type_id'] == 1) $badge_class = 'tipo-ceremonia';
    $evento['badge_class'] = $badge_class;
    return $evento;
}

/* Vai buscar os artistas do evento e gera as iniciais */
function getEventArtistsWithIniciais(PDO $pdo, int $eventId): array {
    $artistas = db_getEventArtists($pdo, $eventId);
    foreach ($artistas as &$artista) {
        $palavras = explode(' ', $artista['name']);
        $iniciais = '';
        foreach ($palavras as $p) {
            $iniciais .= strtoupper($p[0]);
            if (strlen($iniciais) >= 2) break;
        }
        $artista['iniciais'] = $iniciais;
    }
    return $artistas;
}

/* Vai buscar o rating do evento */
function getEventRating(PDO $pdo, int $eventId): array {
    return db_getEventRating($pdo, $eventId);
}

/* Valida o id e redireciona se inválido */
function validarIdEvento(int $id): void {
    if ($id <= 0) {
        header('Location: manage_events.php');
        exit;
    }
}

/* Valida se o evento existe e redireciona se não existir */
function validarEvento(array|false $evento): void {
    if (!$evento) {
        header('Location: manage_events.php');
        exit;
    }
}

/* Gera o HTML da mensagem de sucesso */
function renderSucessoEvento(bool $success): string {
    if (!$success) return '';
    return '<div class="alert-feedback alert-success-feedback">
        <i class="bi bi-check-circle-fill me-2"></i>Evento atualizado com sucesso.
    </div>';
}

/* Gera o HTML das mensagens de erro */
function renderErrosEvento(array $errors): string {
    if (empty($errors)) return '';
    $msgs = implode('<br>', array_map('htmlspecialchars', $errors));
    return '<div class="alert-feedback alert-error-feedback">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>' . $msgs . '
    </div>';
}

/* Gera o HTML da imagem actual do evento */
function renderImagemEvento(array $evento): string {
    if (empty($evento['image'])) return '';
    return '<div class="mb-2">
        <img src="../../' . htmlspecialchars($evento['image']) . '"
             alt="Imagem atual" style="height:60px;border-radius:4px;border:1px solid #333;">
    </div>';
}

/* Gera o HTML das opções de tipos de evento */
function renderOpcoesEventTypes(array $types, int $selectedId): string {
    $html = '<option value="">-- Selecionar --</option>';
    foreach ($types as $type) {
        $selected = $type['id'] == $selectedId ? 'selected' : '';
        $html .= '<option value="' . $type['id'] . '" ' . $selected . '>'
               . htmlspecialchars($type['name']) . '</option>';
    }
    return $html;
}

/* Gera o HTML das opções de barracas */
function renderOpcoesTents(array $tents, ?int $selectedId): string {
    $html = '<option value="">-- Nenhuma --</option>';
    foreach ($tents as $tent) {
        $selected = $tent['id'] == $selectedId ? 'selected' : '';
        $html .= '<option value="' . $tent['id'] . '" ' . $selected . '>'
               . htmlspecialchars($tent['name']) . '</option>';
    }
    return $html;
}

/* Trata toda a lógica de edição do evento */
function processarEdicaoEvento(PDO $pdo, int $id): array {
    $evento  = getEventById($pdo, $id);
    $errors  = [];
    $success = false;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name          = trim($_POST['name']         ?? '');
        $description   = trim($_POST['description']  ?? '');
        $date_time     = trim($_POST['date_time']     ?? '');
        $location      = trim($_POST['location']      ?? '');
        $event_type_id = (int)($_POST['event_type_id'] ?? 0);
        $tent_id       = ($_POST['tent_id'] ?? '') !== '' ? (int)$_POST['tent_id'] : null;

        if ($name === '')         $errors[] = 'O nome é obrigatório.';
        if ($date_time === '')    $errors[] = 'A data e hora são obrigatórias.';
        if ($location === '')     $errors[] = 'A localização é obrigatória.';
        if ($event_type_id <= 0) $errors[] = 'Seleciona um tipo de evento.';

        $image = $evento['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext       = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $newName   = 'event_' . $id . '_' . time() . '.' . $ext;
            $uploadDir = '../../images/events/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $newName)) {
                $image = 'images/events/' . $newName;
            } else {
                $errors[] = 'Erro ao fazer upload da imagem.';
            }
        }

        if (empty($errors)) {
            updateEvent($pdo, $id, [
                'name'          => $name,
                'description'   => $description,
                'date_time'     => date('Y-m-d H:i:s', strtotime($date_time)),
                'location'      => $location,
                'event_type_id' => $event_type_id,
                'tent_id'       => $tent_id,
                'image'         => $image,
            ]);
            $evento  = getEventById($pdo, $id);
            $success = true;
        }
    }

    $datetimeValue = (new DateTime($evento['date_time']))->format('Y-m-d\TH:i');

    return [
        'errors'        => $errors,
        'success'       => $success,
        'evento'        => $evento,
        'datetimeValue' => $datetimeValue,
    ];
}
?>