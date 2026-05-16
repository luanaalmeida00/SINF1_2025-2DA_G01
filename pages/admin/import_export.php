<?php
include '../../includes/db.php';
include '../../includes/bll_import_export.php';

/* Exportar se pedido via GET */
if (isset($_GET['export'])) {
    exportCSV($pdo, $_GET['export']);
}

/* Processar import se formulário submetido */
$resultado     = processarImport($pdo);
$importSuccess = $resultado['success'];
$importErrors  = $resultado['errors'];

$activeEntity  = $_GET['entity'] ?? $_POST['entity'] ?? null;
$panels        = getPanels();
$toShow        = ($activeEntity && isset($panels[$activeEntity]))
    ? [$activeEntity => $panels[$activeEntity]]
    : $panels;
$colClass      = count($toShow) === 1 ? 'col-lg-6 offset-lg-3' : 'col-lg-4';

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
      <h1 class="dash-title">
        <i class="bi bi-file-earmark-arrow-up me-2" style="color:#F4A261"></i>Import / Export CSV
      </h1>
      <p class="dash-subtitle"><?= getSubtitulo($activeEntity) ?></p>
    </div>
    <?= $activeEntity ? '<a href="import_export.php" class="btn-outline-r" style="font-size:0.82rem"><i class="bi bi-grid me-1"></i>Ver todos</a>' : '' ?>
  </div>

  <?= renderImportSuccess($importSuccess) ?>
  <?= renderImportErrors($importErrors) ?>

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

        <div class="csv-section">
          <div class="csv-section-label"><i class="bi bi-download me-1"></i>Exportar</div>
          <p class="csv-desc">Gera um CSV com todos os <?= strtolower($p['label']) ?> da base de dados.</p>
          <a href="import_export.php?export=<?= $key ?>" class="btn-roxo w-100 text-center">
            <i class="bi bi-file-earmark-arrow-down me-2"></i>Exportar <?= strtolower($p['label']) ?>.csv
          </a>
        </div>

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