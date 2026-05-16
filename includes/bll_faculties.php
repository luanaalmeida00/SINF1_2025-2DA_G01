<?php
include_once 'dal_faculty.php';

/* Vai buscar todas as faculdades para a tabela */
function getAllFacultiesForTable(PDO $pdo): array {
    return db_getAllFaculties($pdo);
}

/* Vai buscar todas as faculdades com horário da barraca */
function getFaculdades(PDO $pdo): array {
    return db_getFaculdades($pdo);
}

/* Vai buscar uma faculdade pelo id */
function getFacultyById(PDO $pdo, int $id): array|false {
    return db_getFacultyById($pdo, $id);
}

/* Activa ou desactiva uma faculdade */
function setFacultyState(PDO $pdo, int $id, int $state): void {
    db_setFacultyState($pdo, $id, $state);
}

/* Actualiza uma faculdade */
function updateFaculty(PDO $pdo, int $id, array $data): void {
    db_updateFaculty($pdo, $id, $data);
}

/* Cria uma nova faculdade */
function createFaculty(PDO $pdo, array $data): int {
    return db_createFaculty($pdo, $data);
}

/* Valida o id e redireciona se inválido */
function validarIdFaculdade(int $id): void {
    if ($id <= 0) {
        header('Location: manage_faculties.php');
        exit;
    }
}

/* Valida se a faculdade existe e redireciona se não existir */
function validarFaculdade(array|false $faculty): void {
    if (!$faculty) {
        header('Location: manage_faculties.php');
        exit;
    }
}

/* Gera o HTML da mensagem de sucesso */
function renderSucessoFaculdade(bool $success): string {
    if (!$success) return '';
    return '<div class="alert-feedback alert-success-feedback">
        <i class="bi bi-check-circle-fill me-2"></i>Faculdade atualizada com sucesso.
    </div>';
}

/* Gera o HTML das mensagens de erro */
function renderErrosFaculdade(array $errors): string {
    if (empty($errors)) return '';
    $msgs = implode('<br>', array_map('htmlspecialchars', $errors));
    return '<div class="alert-feedback alert-error-feedback">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>' . $msgs . '
    </div>';
}

/* Trata toda a lógica de edição da faculdade */
function processarEdicaoFaculdade(PDO $pdo, int $id): array {
    $faculty = getFacultyById($pdo, $id);
    $errors  = [];
    $success = false;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name        = trim($_POST['name']        ?? '');
        $acronym     = strtoupper(trim($_POST['acronym'] ?? ''));
        $description = trim($_POST['description'] ?? '');
        $color       = trim($_POST['color']       ?? '');

        if ($name === '')    $errors[] = 'O nome é obrigatório.';
        if ($acronym === '') $errors[] = 'A sigla é obrigatória.';
        if ($color !== '' && !preg_match('/^#[0-9A-Fa-f]{6}$/', $color)) {
            $errors[] = 'A cor deve estar no formato hexadecimal (ex: #0055A5).';
        }

        if (empty($errors)) {
            updateFaculty($pdo, $id, [
                'name'        => $name,
                'acronym'     => $acronym,
                'description' => $description,
                'color'       => $color ?: null,
            ]);
            $faculty = getFacultyById($pdo, $id);
            $success = true;
        }
    }

    return [
        'errors'  => $errors,
        'success' => $success,
        'faculty' => $faculty,
    ];
}
?>