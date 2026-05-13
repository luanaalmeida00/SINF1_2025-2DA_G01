<?php
include '../../includes/db.php';
include '../../includes/bll_events.php';

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name          = trim($_POST['name']          ?? '');
    $description   = trim($_POST['description']   ?? '');
    $date_time     = trim($_POST['date_time']      ?? '');
    $location      = trim($_POST['location']       ?? '');
    $event_type_id = (int) ($_POST['event_type_id'] ?? 0);
    $tent_id       = ($_POST['tent_id'] ?? '') !== '' ? (int) $_POST['tent_id'] : null;

    // Validações
    if ($name === '')         $errors[] = 'O nome é obrigatório.';
    if ($date_time === '')    $errors[] = 'A data e hora são obrigatórias.';
    if ($location === '')     $errors[] = 'A localização é obrigatória.';
    if ($event_type_id <= 0)  $errors[] = 'Seleciona um tipo de evento.';

    // Imagem
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext       = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $newName   = 'event_' . time() . '.' . $ext;
        $uploadDir = '../../images/events/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $newName)) {
            $image = 'images/events/' . $newName;
        } else {
            $errors[] = 'Erro ao fazer upload da imagem.';
        }
    }

    if (empty($errors)) {
        createEvent($pdo, [
            'name'          => $name,
            'description'   => $description,
            'date_time'     => date('Y-m-d H:i:s', strtotime($date_time)),
            'location'      => $location,
            'event_type_id' => $event_type_id,
            'tent_id'       => $tent_id,
            'image'         => $image,
        ]);
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Novo Evento – Queima das Fitas 2026</title>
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
      <h2 style="margin:0;">Novo Evento</h2>
    </div>

    <!-- Feedback -->
    <?php if ($success): ?>
      <div class="alert-feedback alert-success-feedback">
        <i class="bi bi-check-circle-fill me-2"></i>Evento criado com sucesso.
        <a href="manage_events.php" style="color:inherit;margin-left:0.5rem;text-decoration:underline">Ver lista</a>
      </div>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
      <div class="alert-feedback alert-error-feedback">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= implode('<br>', array_map('htmlspecialchars', $errors)) ?>
      </div>
    <?php endif; ?>

    <div class="form-card">
      <form action="new_event.php" method="POST" enctype="multipart/form-data">

        <div class="row g-3">

          <!-- Nome -->
          <div class="col-md-8">
            <label class="form-label">Nome do evento</label>
            <input type="text" name="name" class="form-control form-dark"
                   placeholder="ex: Concerto de Abertura"
                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
          </div>

          <!-- Tipo -->
          <div class="col-md-4">
            <label class="form-label">Tipo</label>
            <select name="event_type_id" class="form-control form-dark" required>
              <option value="">-- Selecionar --</option>
              <?php foreach (getEventTypes($pdo) as $type): ?>
                <option value="<?= $type['id'] ?>"
                  <?= (($_POST['event_type_id'] ?? '') == $type['id']) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($type['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Data e hora -->
          <div class="col-md-6">
            <label class="form-label">Data e hora</label>
            <input type="datetime-local" name="date_time" class="form-control form-dark"
                   value="<?= htmlspecialchars($_POST['date_time'] ?? '') ?>" required>
          </div>

          <!-- Localização -->
          <div class="col-md-6">
            <label class="form-label">Localização</label>
            <input type="text" name="location" class="form-control form-dark"
                   placeholder="ex: Palco Principal – Parque da Cidade"
                   value="<?= htmlspecialchars($_POST['location'] ?? '') ?>" required>
          </div>

          <!-- Barraca -->
          <div class="col-md-6">
            <label class="form-label">Barraca associada <span style="color:#555">(opcional)</span></label>
            <select name="tent_id" class="form-control form-dark">
              <option value="">-- Nenhuma --</option>
              <?php foreach (getAllTents($pdo) as $tent): ?>
                <option value="<?= $tent['id'] ?>"
                  <?= (($_POST['tent_id'] ?? '') == $tent['id']) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($tent['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Imagem -->
          <div class="col-md-6">
            <label class="form-label">Imagem <span style="color:#555">(opcional)</span></label>
            <input type="file" name="image" class="form-control form-dark" accept="image/*">
          </div>

          <!-- Descrição -->
          <div class="col-12">
            <label class="form-label">Descrição</label>
            <textarea name="description" class="form-control form-dark" rows="4"
                      placeholder="Descrição do evento..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
          </div>

        </div>

        <div class="d-flex gap-3 mt-4">
          <button type="submit" class="btn-roxo">
            <i class="bi bi-plus-circle me-2"></i>Criar Evento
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