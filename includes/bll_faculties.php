<?php
include_once 'dal_faculty.php';

/* Vai buscar todas as faculdades para a tabela */
function getAllFacultiesForTable(PDO $pdo): array {
    return db_getAllFaculties($pdo);
}

/* Vai buscar todas as faculdades com horário da barraca e campos pré-calculados */
function getFaculdades(PDO $pdo): array {
    $faculdades = db_getFaculdades($pdo);
    $claras = ['#E9C46A', '#F4A261'];
    foreach ($faculdades as &$f) {
        $f['cor_texto']   = in_array($f['color'], $claras) ? '#111' : '#fff';
        $f['opening_fmt'] = $f['opening_time'] ? substr($f['opening_time'], 0, 5) : null;
        $f['closing_fmt'] = $f['closing_time'] ? substr($f['closing_time'], 0, 5) : null;
    }
    return $faculdades;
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

/* Renderiza a grelha de faculdades */
function renderFaculdadesGrid(array $faculdades): string {
    ob_start(); ?>
    <div class="row g-3">
      <?php foreach ($faculdades as $f): ?>
      <div class="col-12 col-sm-6 col-lg-3">
        <div class="fac-card">
          <div class="fac-topo" style="background:<?= htmlspecialchars($f['color']) ?>;color:<?= $f['cor_texto'] ?>">
            <?= htmlspecialchars($f['acronym']) ?>
          </div>
          <div class="fac-body">
            <div class="fac-nome"><?= htmlspecialchars($f['name']) ?></div>
            <div class="fac-sigla-label">Universidade do Porto</div>
            <div class="fac-meta"><i class="bi bi-info-circle"></i><?= htmlspecialchars($f['description']) ?></div>
            <?php if ($f['opening_fmt']): ?>
            <div class="fac-alunos"><i class="bi bi-shop me-1"></i>Barraca: Aberta <?= $f['opening_fmt'] ?>h – <?= $f['closing_fmt'] ?>h</div>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php return ob_get_clean();
}
?>