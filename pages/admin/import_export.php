<?php
include '../../includes/db.php';

/* ══════════════════════════════════════════
   EXPORT — tem de vir ANTES de qualquer HTML
   ══════════════════════════════════════════ */
function parseCSVRow(array $row): array {
    // Se a linha veio toda numa célula, tenta partir manualmente
    if (count($row) === 1) {
        $line = trim($row[0], '"');
        $line = str_replace('""', '"', $line);
        return str_getcsv($line);
    }
    return $row;
}
if (isset($_GET['export'])) {
    $entity = $_GET['export'];

    switch ($entity) {
        case 'artists':
            $rows = $pdo->query("SELECT id, name, genre, country, biography FROM artist ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
            $headers  = ['id','name','genre','country','biography'];
            $filename = 'artistas.csv';
            break;
        case 'events':
            $rows = $pdo->query("
                SELECT e.id, e.name, et.name AS type, e.date_time, e.location, e.description
                FROM event e
                JOIN event_type et ON et.id = e.event_type_id
                ORDER BY e.date_time ASC
            ")->fetchAll(PDO::FETCH_ASSOC);
            $headers  = ['id','name','type','date_time','location','description'];
            $filename = 'eventos.csv';
            break;
        case 'tents':
            $rows = $pdo->query("
                SELECT t.id, t.name, f.acronym AS faculty, t.location, t.opening_time, t.closing_time, t.description
                FROM tent t
                JOIN faculty f ON f.id = t.faculty_id
                ORDER BY f.acronym ASC
            ")->fetchAll(PDO::FETCH_ASSOC);
            $headers  = ['id','name','faculty','location','opening_time','closing_time','description'];
            $filename = 'barracas.csv';
            break;
        default:
            header('Location: import_export.php');
            exit;
    }

    // Limpar qualquer output anterior (por ex. warnings PHP)
    if (ob_get_length()) ob_clean();

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $out = fopen('php://output', 'w');
    fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM UTF-8
    fputcsv($out, $headers);
    foreach ($rows as $row) fputcsv($out, $row);
    fclose($out);
    exit;
}

/* ══════════════════════════════════════════
   IMPORT
   ══════════════════════════════════════════ */
$importSuccess = [];
$importErrors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['entity'], $_FILES['csv_file'])) {
    $entity = $_POST['entity'];
    $file   = $_FILES['csv_file'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $importErrors[] = 'Erro ao fazer upload do ficheiro.';
    } elseif (strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'csv') {
        $importErrors[] = 'O ficheiro deve ser do tipo CSV.';
    } else {
        $handle = fopen($file['tmp_name'], 'r');
        $bom = fread($handle, 3);
        if ($bom !== "\xEF\xBB\xBF") rewind($handle);

        fgetcsv($handle); // ignorar cabeçalho
        $imported = 0;
        $skipped  = 0;

        while (($row = fgetcsv($handle)) !== false) {
            $row = parseCSVRow($row);  // ← adiciona esta linha
            try {
                switch ($entity) {
                    case 'artists':
                        if (count($row) < 2) { $skipped++; break; }
                        $pdo->prepare("
                            INSERT INTO artist (name, genre, country, biography, state)
                            VALUES (:name, :genre, :country, :biography, 1)
                        ")->execute([
                            ':name'      => trim($row[1] ?? $row[0]),
                            ':genre'     => trim($row[2] ?? ''),
                            ':country'   => trim($row[3] ?? ''),
                            ':biography' => trim($row[4] ?? ''),
                        ]);
                        $imported++;
                        break;

                    case 'events':
                        if (count($row) < 4) { $skipped++; break; }
                        $typeStmt = $pdo->prepare("SELECT id FROM event_type WHERE name = :name LIMIT 1");
                        $typeStmt->execute([':name' => trim($row[2] ?? '')]);
                        $typeId = $typeStmt->fetchColumn() ?: 1;
                        $pdo->prepare("
                            INSERT INTO event (name, event_type_id, date_time, location, description, state)
                            VALUES (:name, :type_id, :date_time, :location, :description, 1)
                        ")->execute([
                            ':name'        => trim($row[1] ?? $row[0]),
                            ':type_id'     => $typeId,
                            ':date_time'   => trim($row[3] ?? ''),
                            ':location'    => trim($row[4] ?? ''),
                            ':description' => trim($row[5] ?? ''),
                        ]);
                        $imported++;
                        break;

                    case 'tents':
                        if (count($row) < 4) { $skipped++; break; }
                        $facStmt = $pdo->prepare("SELECT id FROM faculty WHERE acronym = :acronym LIMIT 1");
                        $facStmt->execute([':acronym' => trim($row[2] ?? '')]);
                        $facId = $facStmt->fetchColumn();
                        if (!$facId) { $skipped++; break; }
                        $pdo->prepare("
                            INSERT INTO tent (name, faculty_id, location, opening_time, closing_time, description, state)
                            VALUES (:name, :faculty_id, :location, :opening_time, :closing_time, :description, 1)
                        ")->execute([
                            ':name'         => trim($row[1] ?? $row[0]),
                            ':faculty_id'   => $facId,
                            ':location'     => trim($row[3] ?? ''),
                            ':opening_time' => trim($row[4] ?? '00:00'),
                            ':closing_time' => trim($row[5] ?? '00:00'),
                            ':description'  => trim($row[6] ?? ''),
                        ]);
                        $imported++;
                        break;
                }
            } catch (PDOException $e) {
                $skipped++;
            }
        }
        fclose($handle);

        $labels = ['artists' => 'artistas', 'events' => 'eventos', 'tents' => 'barracas'];
        $importSuccess[] = "Import concluído: <strong>$imported</strong> " . ($labels[$entity] ?? '') . " adicionados" . ($skipped ? ", <strong>$skipped</strong> ignorados." : ".");
    }
}

// Entidade activa (para mostrar só o painel certo)
$activeEntity = $_GET['entity'] ?? $_POST['entity'] ?? null;

include '../../includes/header.php';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Import / Export CSV – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>

<!-- Breadcrumb -->
<div class="admin-breadcrumb">
  <div class="container">
    <span>
      <a href="dashboard.php" class="admin-bc-link"><i class="bi bi-shield-lock me-1"></i>Dashboard</a>
      <span class="admin-bc-sep">/</span> Import / Export CSV
    </span>
    <span class="admin-badge">Admin</span>
  </div>
</div>

<div class="container" style="padding: 2.5rem 0 4rem;">

  <div class="dash-welcome">
    <div>
      <h1 class="dash-title"><i class="bi bi-file-earmark-arrow-up me-2" style="color:#F4A261"></i>Import / Export CSV</h1>
      <p class="dash-subtitle">
        <?php if ($activeEntity === 'artists'): ?>Importa ou exporta artistas do festival.
        <?php elseif ($activeEntity === 'events'): ?>Importa ou exporta eventos do festival.
        <?php elseif ($activeEntity === 'tents'): ?>Importa ou exporta barracas do festival.
        <?php else: ?>Importa dados a partir de ficheiros CSV ou exporta a informação da base de dados.
        <?php endif; ?>
      </p>
    </div>
    <?php if ($activeEntity): ?>
      <a href="import_export.php" class="btn-outline-r" style="font-size:0.82rem">
        <i class="bi bi-grid me-1"></i>Ver todos
      </a>
    <?php endif; ?>
  </div>

  <!-- Feedback -->
  <?php foreach ($importSuccess as $msg): ?>
    <div class="alert-feedback alert-success-feedback mb-3">
      <i class="bi bi-check-circle-fill me-2"></i><?= $msg ?>
    </div>
  <?php endforeach; ?>
  <?php foreach ($importErrors as $msg): ?>
    <div class="alert-feedback alert-error-feedback mb-3">
      <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($msg) ?>
    </div>
  <?php endforeach; ?>

  <?php
  // Definir quais painéis mostrar
  $panels = [
    'artists' => ['label' => 'Artistas',  'color' => '#E63946', 'icon' => 'bi-music-note-list',  'cols' => 'id, name, genre, country, biography'],
    'events'  => ['label' => 'Eventos',   'color' => '#6a0dad', 'icon' => 'bi-calendar-event',   'cols' => 'id, name, type, date_time, location, description'],
    'tents'   => ['label' => 'Barracas',  'color' => '#2A9D8F', 'icon' => 'bi-house-door',       'cols' => 'id, name, faculty, location, opening_time, closing_time, description'],
  ];

  $toShow = $activeEntity && isset($panels[$activeEntity])
    ? [$activeEntity => $panels[$activeEntity]]
    : $panels;

  $colClass = count($toShow) === 1 ? 'col-lg-6 offset-lg-3' : 'col-lg-4';
  ?>

  <div class="row g-4">
    <?php foreach ($toShow as $key => $p): ?>
    <div class="<?= $colClass ?>">
      <div class="csv-panel">
        <div class="csv-panel-header" style="border-color:<?= $p['color'] ?>">
          <div class="csv-icon" style="background:<?= $p['color'] ?>"><i class="bi <?= $p['icon'] ?>"></i></div>
          <div>
            <div class="csv-panel-title"><?= $p['label'] ?></div>
            <div class="csv-panel-sub">Import e export de <?= strtolower($p['label']) ?></div>
          </div>
        </div>

        <!-- Export -->
        <div class="csv-section">
          <div class="csv-section-label"><i class="bi bi-download me-1"></i>Exportar</div>
          <p class="csv-desc">Gera um CSV com todos os <?= strtolower($p['label']) ?> da base de dados.</p>
          <a href="import_export.php?export=<?= $key ?>" class="btn-roxo w-100 text-center">
            <i class="bi bi-file-earmark-arrow-down me-2"></i>Exportar <?= strtolower($p['label']) ?>.csv
          </a>
        </div>

        <!-- Import -->
        <div class="csv-section">
          <div class="csv-section-label"><i class="bi bi-upload me-1"></i>Importar</div>
          <p class="csv-desc">Colunas esperadas no CSV:<br><code><?= $p['cols'] ?></code></p>
          <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="entity" value="<?= $key ?>">
            <input type="hidden" name="return_entity" value="<?= $key ?>">
            <input type="file" name="csv_file" accept=".csv" class="form-control form-dark mb-2" required>
            <button type="submit" class="btn-outline-r w-100 text-center">
              <i class="bi bi-file-earmark-arrow-up me-2"></i>Importar CSV
            </button>
          </form>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="csv-note mt-4">
    <i class="bi bi-info-circle me-2"></i>
    O import ignora a coluna <code>id</code> — os IDs são gerados automaticamente.
    Para eventos, <code>type</code> deve ser o nome exacto (ex: <em>Concerto</em>).
    Para barracas, <code>faculty</code> deve ser a sigla exacta (ex: <em>FEUP</em>).
  </div>

</div>

<?php include '../../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>