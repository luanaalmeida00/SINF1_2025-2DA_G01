<?php
include '../../includes/db.php';
include '../../includes/bll_tents.php';

// Validar id na URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header('Location: manage_tents.php');
    exit;
}

// Carregar barraca
$tent = getTentById($pdo, $id);
if (!$tent) {
    header('Location: manage_tents.php');
    exit;
}

$errors  = [];
$success = false;

// Processar formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name         = trim($_POST['name']         ?? '');
    $description  = trim($_POST['description']  ?? '');
    $location     = trim($_POST['location']      ?? '');
    $faculty_id   = (int) ($_POST['faculty_id']  ?? 0);
    $opening_time = trim($_POST['opening_time']  ?? '');
    $closing_time = trim($_POST['closing_time']  ?? '');

    // Validações básicas
    if ($name === '')         $errors[] = 'O nome é obrigatório.';
    if ($location === '')     $errors[] = 'A localização é obrigatória.';
    if ($faculty_id <= 0)     $errors[] = 'Seleciona uma faculdade.';
    if ($opening_time === '') $errors[] = 'A hora de abertura é obrigatória.';
    if ($closing_time === '') $errors[] = 'A hora de encerramento é obrigatória.';

    // Imagem: manter a atual ou substituir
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
        // Recarregar dados atualizados
        $tent    = getTentById($pdo, $id);
        $success = true;
    }
}

// Preparar valores para os inputs time (formato HH:MM)
$openingValue = substr($tent['opening_time'], 0, 5);
$closingValue = substr($tent['closing_time'], 0, 5);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Barraca – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>

<?php include '../../includes/header.php'; ?>

<section>
  <div class="container">

    <div class="d-flex align-items-center gap-3 mb-4">
      <a href="manage_tents.php" style="color:#6a0dad;text-decoration:none;">
        <i class="bi bi-arrow-left"></i> Gerir Barracas
      </a>
      <h2 style="margin:0;">Editar Barraca</h2>
    </div>

    <!-- Feedback -->
    <?php if ($success): ?>
      <div class="alert-feedback alert-success-feedback">
        <i class="bi bi-check-circle-fill me-2"></i>Barraca atualizada com sucesso.
      </div>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
      <div class="alert-feedback alert-error-feedback">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= implode('<br>', array_map('htmlspecialchars', $errors)) ?>
      </div>
    <?php endif; ?>

    <div class="form-card">
      <form action="edit_tent.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">

        <div class="row g-3">

          <!-- Nome da barraca -->
          <div class="col-md-8">
            <label class="form-label">Nome da barraca</label>
            <input type="text" name="name" class="form-control form-dark"
                   value="<?= htmlspecialchars($tent['name']) ?>" required>
          </div>

          <!-- Faculdade associada -->
          <div class="col-md-4">
            <label class="form-label">Faculdade associada</label>
            <select name="faculty_id" class="form-control form-dark" required>
              <option value="">-- Selecionar --</option>
              <?php foreach (getAllFaculties($pdo) as $faculty): ?>
                <option value="<?= $faculty['id'] ?>"
                  <?= $faculty['id'] == $tent['faculty_id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($faculty['acronym']) ?> – <?= htmlspecialchars($faculty['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Localização no recinto -->
          <div class="col-md-12">
            <label class="form-label">Localização no recinto</label>
            <input type="text" name="location" class="form-control form-dark"
                   value="<?= htmlspecialchars($tent['location']) ?>" required>
          </div>

          <!-- Hora de abertura -->
          <div class="col-md-6">
            <label class="form-label">Hora de abertura</label>
            <input type="time" name="opening_time" class="form-control form-dark"
                   value="<?= $openingValue ?>" required>
          </div>

          <!-- Hora de encerramento -->
          <div class="col-md-6">
            <label class="form-label">Hora de encerramento</label>
            <input type="time" name="closing_time" class="form-control form-dark"
                   value="<?= $closingValue ?>" required>
          </div>

          <!-- Imagem -->
          <div class="col-md-12">
            <label class="form-label">Imagem <span style="color:#555">(deixa vazio para manter a atual)</span></label>
            <?php if ($tent['image']): ?>
              <div class="mb-2">
                <img src="../../<?= htmlspecialchars($tent['image']) ?>"
                     alt="Imagem atual" style="height:60px;border-radius:4px;border:1px solid #333;">
              </div>
            <?php endif; ?>
            <input type="file" name="image" class="form-control form-dark" accept="image/*">
          </div>

          <!-- Descrição -->
          <div class="col-12">
            <label class="form-label">Descrição</label>
            <textarea name="description" class="form-control form-dark"
                      rows="4"><?= htmlspecialchars($tent['description'] ?? '') ?></textarea>
          </div>

        </div>

        <div class="d-flex gap-3 mt-4">
          <button type="submit" class="btn-roxo">
            <i class="bi bi-pencil me-2"></i>Guardar Alterações
          </button>
          <a href="manage_tents.php" class="btn-outline-r">Cancelar</a>
        </div>

      </form>
    </div>

  </div>
</section>

<?php include '../../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>