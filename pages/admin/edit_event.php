<?php
include '../../includes/db.php';
include '../../includes/bll_events.php';

// Validar id na URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header('Location: manage_events.php');
    exit;
}

// Carregar evento
$evento = getEventById($pdo, $id);
if (!$evento) {
    header('Location: manage_events.php');
    exit;
}

$errors  = [];
$success = false;

// Processar formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name         = trim($_POST['name']         ?? '');
    $description  = trim($_POST['description']  ?? '');
    $date_time    = trim($_POST['date_time']     ?? '');
    $location     = trim($_POST['location']      ?? '');
    $event_type_id = (int) ($_POST['event_type_id'] ?? 0);
    $tent_id      = ($_POST['tent_id'] ?? '') !== '' ? (int) $_POST['tent_id'] : null;

    // Validações básicas
    if ($name === '')        $errors[] = 'O nome é obrigatório.';
    if ($date_time === '')   $errors[] = 'A data e hora são obrigatórias.';
    if ($location === '')    $errors[] = 'A localização é obrigatória.';
    if ($event_type_id <= 0) $errors[] = 'Seleciona um tipo de evento.';

    // Imagem: manter a atual ou substituir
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
        // Recarregar dados atualizados
        $evento  = getEventById($pdo, $id);
        $success = true;
    }
}

// Preparar valor para o input datetime-local  (formato: "2026-05-06T22:30")
$datetimeValue = (new DateTime($evento['date_time']))->format('Y-m-d\TH:i');
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Evento – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>

<?php include '../../includes/header.php'; ?>

<section>
  <div class="container">

    <div class="d-flex align-items-center gap-3 mb-4">
      <a href="manage_events.php" style="color:#6a0dad;text-decoration:none;">
        <i class="bi bi-arrow-left"></i> Gerir Eventos
      </a>
      <h2 style="margin:0;">Editar Evento</h2>
    </div>

    <!-- Feedback -->
    <?php if ($success): ?>
      <div class="alert-feedback alert-success-feedback">
        <i class="bi bi-check-circle-fill me-2"></i>Evento atualizado com sucesso.
      </div>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
      <div class="alert-feedback alert-error-feedback">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= implode('<br>', array_map('htmlspecialchars', $errors)) ?>
      </div>
    <?php endif; ?>

    <div class="form-card">
      <form action="edit_event.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">

        <div class="row g-3">

          <!-- Nome -->
          <div class="col-md-8">
            <label class="form-label">Nome do evento</label>
            <input type="text" name="name" class="form-control form-dark"
                   value="<?= htmlspecialchars($evento['name']) ?>" required>
          </div>

          <!-- Tipo -->
          <div class="col-md-4">
            <label class="form-label">Tipo</label>
            <select name="event_type_id" class="form-control form-dark" required>
              <option value="">-- Selecionar --</option>
              <?php foreach (getEventTypes($pdo) as $type): ?>
                <option value="<?= $type['id'] ?>"
                  <?= $type['id'] == $evento['event_type_id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($type['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Data e hora -->
          <div class="col-md-6">
            <label class="form-label">Data e hora</label>
            <input type="datetime-local" name="date_time" class="form-control form-dark"
                   value="<?= $datetimeValue ?>" required>
          </div>

          <!-- Localização -->
          <div class="col-md-6">
            <label class="form-label">Localização</label>
            <input type="text" name="location" class="form-control form-dark"
                   value="<?= htmlspecialchars($evento['location']) ?>" required>
          </div>

          <!-- Barraca -->
          <div class="col-md-6">
            <label class="form-label">Barraca associada <span style="color:#555">(opcional)</span></label>
            <select name="tent_id" class="form-control form-dark">
              <option value="">-- Nenhuma --</option>
              <?php foreach (getAllTents($pdo) as $tent): ?>
                <option value="<?= $tent['id'] ?>"
                  <?= $tent['id'] == $evento['tent_id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($tent['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Imagem -->
          <div class="col-md-6">
            <label class="form-label">Imagem <span style="color:#555">(deixa vazio para manter a atual)</span></label>
            <?php if ($evento['image']): ?>
              <div class="mb-2">
                <img src="../../<?= htmlspecialchars($evento['image']) ?>"
                     alt="Imagem atual" style="height:60px;border-radius:4px;border:1px solid #333;">
              </div>
            <?php endif; ?>
            <input type="file" name="image" class="form-control form-dark" accept="image/*">
          </div>

          <!-- Descrição -->
          <div class="col-12">
            <label class="form-label">Descrição</label>
            <textarea name="description" class="form-control form-dark"
                      rows="4"><?= htmlspecialchars($evento['description'] ?? '') ?></textarea>
          </div>

        </div>

        <div class="d-flex gap-3 mt-4">
          <button type="submit" class="btn-roxo">
            <i class="bi bi-pencil me-2"></i>Guardar Alterações
          </button>
          <a href="manage_events.php" class="btn-outline-r">Cancelar</a>
        </div>

      </form>
    </div>

  </div>
</section>

<?php include '../../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>