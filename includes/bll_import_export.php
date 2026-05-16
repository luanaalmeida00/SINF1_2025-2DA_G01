<?php
include_once 'dal_import_export.php';

/* Normaliza uma linha do CSV */
function parseCSVRow(array $row): array {
    if (count($row) === 1) {
        $line = trim($row[0], '"');
        $line = str_replace('""', '"', $line);
        return str_getcsv($line);
    }
    return $row;
}

/* Vai buscar os dados para exportar consoante a entidade */
function getExportData(PDO $pdo, string $entity): array|false {
    $map = [
        'artists' => fn() => [
            'rows'     => db_exportArtists($pdo),
            'headers'  => ['id','name','genre','country','biography'],
            'filename' => 'artistas.csv',
        ],
        'events' => fn() => [
            'rows'     => db_exportEvents($pdo),
            'headers'  => ['id','name','type','date_time','location','description'],
            'filename' => 'eventos.csv',
        ],
        'tents' => fn() => [
            'rows'     => db_exportTents($pdo),
            'headers'  => ['id','name','faculty','location','opening_time','closing_time','description'],
            'filename' => 'barracas.csv',
        ],
    ];
    return isset($map[$entity]) ? $map[$entity]() : false;
}

/* Envia o CSV para download */
function exportCSV(PDO $pdo, string $entity): void {
    $data = getExportData($pdo, $entity);
    if (!$data) {
        header('Location: import_export.php');
        exit;
    }

    if (ob_get_length()) ob_clean();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $data['filename'] . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $out = fopen('php://output', 'w');
    fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
    fputcsv($out, $data['headers']);
    foreach ($data['rows'] as $row) fputcsv($out, $row);
    fclose($out);
    exit;
}

/* Processa uma linha do CSV de artistas */
function processarLinhaArtista(PDO $pdo, array $row): bool {
    if (count($row) < 2) return false;
    try {
        db_importArtist($pdo, $row);
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

/* Processa uma linha do CSV de eventos */
function processarLinhaEvento(PDO $pdo, array $row): bool {
    if (count($row) < 4) return false;
    try {
        $typeId = db_getEventTypeIdByName($pdo, trim($row[2] ?? ''));
        db_importEvent($pdo, $row, $typeId);
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

/* Processa uma linha do CSV de barracas */
function processarLinhaBarraca(PDO $pdo, array $row): bool {
    if (count($row) < 4) return false;
    try {
        $facId = db_getFacultyIdByAcronym($pdo, trim($row[2] ?? ''));
        if (!$facId) return false;
        db_importTent($pdo, $row, $facId);
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

/* Processa o import de um ficheiro CSV */
function processarImport(PDO $pdo): array {
    if (
        $_SERVER['REQUEST_METHOD'] !== 'POST' ||
        empty($_POST['entity']) ||
        empty($_FILES['csv_file'])
    ) {
        return ['success' => [], 'errors' => []];
    }

    $entity  = $_POST['entity'];
    $file    = $_FILES['csv_file'];
    $errors  = [];
    $success = [];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Erro ao fazer upload do ficheiro.';
        return ['success' => $success, 'errors' => $errors];
    }

    if (strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'csv') {
        $errors[] = 'O ficheiro deve ser do tipo CSV.';
        return ['success' => $success, 'errors' => $errors];
    }

    $handle = fopen($file['tmp_name'], 'r');
    $bom = fread($handle, 3);
    if ($bom !== "\xEF\xBB\xBF") rewind($handle);
    fgetcsv($handle);

    $imported = 0;
    $skipped  = 0;

    $processadores = [
        'artists' => fn($row) => processarLinhaArtista($pdo, $row),
        'events'  => fn($row) => processarLinhaEvento($pdo, $row),
        'tents'   => fn($row) => processarLinhaBarraca($pdo, $row),
    ];

    $processar = $processadores[$entity] ?? null;

    while (($row = fgetcsv($handle)) !== false) {
        $row = parseCSVRow($row);
        $processar && ($processar($row) ? $imported++ : $skipped++);
    }
    fclose($handle);

    $labels = ['artists' => 'artistas', 'events' => 'eventos', 'tents' => 'barracas'];
    $label  = $labels[$entity] ?? '';
    $success[] = "Import concluído: <strong>$imported</strong> $label adicionados"
               . ($skipped ? ", <strong>$skipped</strong> ignorados." : ".");

    return ['success' => $success, 'errors' => $errors];
}

/* Gera o HTML dos painéis de import/export */
function getPanels(): array {
    return [
        'artists' => ['label' => 'Artistas', 'color' => '#E63946', 'icon' => 'bi-music-note-list',  'cols' => 'id, name, genre, country, biography'],
        'events'  => ['label' => 'Eventos',  'color' => '#6a0dad', 'icon' => 'bi-calendar-event',   'cols' => 'id, name, type, date_time, location, description'],
        'tents'   => ['label' => 'Barracas', 'color' => '#2A9D8F', 'icon' => 'bi-house-door',       'cols' => 'id, name, faculty, location, opening_time, closing_time, description'],
    ];
}

/* Gera o HTML do feedback de sucesso */
function renderImportSuccess(array $messages): string {
    $html = '';
    foreach ($messages as $msg) {
        $html .= '<div class="alert-feedback alert-success-feedback mb-3">
            <i class="bi bi-check-circle-fill me-2"></i>' . $msg . '
        </div>';
    }
    return $html;
}

/* Gera o HTML do feedback de erro */
function renderImportErrors(array $messages): string {
    $html = '';
    foreach ($messages as $msg) {
        $html .= '<div class="alert-feedback alert-error-feedback mb-3">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>' . htmlspecialchars($msg) . '
        </div>';
    }
    return $html;
}

/* Gera o subtítulo consoante a entidade activa */
function getSubtitulo(string|null $entity): string {
    $map = [
        'artists' => 'Importa ou exporta artistas do festival.',
        'events'  => 'Importa ou exporta eventos do festival.',
        'tents'   => 'Importa ou exporta barracas do festival.',
    ];
    return $map[$entity] ?? 'Importa dados a partir de ficheiros CSV ou exporta a informação da base de dados.';
}
?>