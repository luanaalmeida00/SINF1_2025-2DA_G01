<?php
include '../../includes/db.php';
include '../../includes/bll_tents.php';

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name         = trim($_POST['name']         ?? '');
    $faculty_id   = (int) ($_POST['faculty_id'] ?? 0);
    $location     = trim($_POST['location']      ?? '');
    $opening_time = trim($_POST['opening_time']  ?? '');
    $closing_time = trim($_POST['closing_time']  ?? '');
    $description  = trim($_POST['description']   ?? '');

    // Validações
    if ($name === '')         $errors[] = 'O nome é obrigatório.';
    if ($faculty_id <= 0)     $errors[] = 'Seleciona uma faculdade.';
    if ($location === '')     $errors[] = 'A localização é obrigatória.';
    if ($opening_time === '') $errors[] = 'A hora de abertura é obrigatória.';
    if ($closing_time === '') $errors[] = 'A hora de encerramento é obrigatória.';

    // Imagem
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

$faculties = getAllFaculties($pdo);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nova Barraca – Queima das Fitas 2026</title>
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
      <h2 style="margin:0;">Nova Barraca</h2>
    </div>

    <!-- Feedback -->
    <?php if ($success): ?>
      <div class="alert-feedback alert-success-feedback">
        <i class="bi bi-check-circle-fill me-2"></i>Barraca criada com sucesso.
        <a href="manage_tents.php" style="color:inherit;margin-left:0.5rem;text-decoration:underline">Ver lista</a>
      </div>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
      <div class="alert-feedback alert-error-feedback">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= implode('<br>', array_map('htmlspecialchars', $errors)) ?>
      </div>
    <?php endif; ?>

    <div class="form-card">
      <form action="new_tent.php" method="POST" enctype="multipart/form-data">

        <div class="row g-3">

          <!-- Nome -->
          <div class="col-md-8">
            <label class="form-label">Nome da barraca</label>
            <input type="text" name="name" class="form-control form-dark"
                   placeholder="ex: Barraca da FEUP"
                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
          </div>

          <!-- Faculdade -->
          <div class="col-md-4">
            <label class="form-label">Faculdade associada</label>
            <select name="faculty_id" class="form-control form-dark" required>
              <option value="">-- Selecionar --</option>
              <?php foreach ($faculties as $f): ?>
                <option value="<?= $f['id'] ?>"
                  <?= (($_POST['faculty_id'] ?? '') == $f['id']) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($f['acronym'] . ' – ' . $f['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Localização -->
          <div class="col-md-6">
            <label class="form-label">Localização no recinto</label>
            <input type="text" name="location" class="form-control form-dark"
                   placeholder="ex: Zona Norte – Parque da Cidade"
                   value="<?= htmlspecialchars($_POST['location'] ?? '') ?>" required>
          </div>

          <!-- Hora de abertura -->
          <div class="col-md-3">
            <label class="form-label">Hora de abertura</label>
            <input type="time" name="opening_time" class="form-control form-dark"
                   value="<?= htmlspecialchars($_POST['opening_time'] ?? '') ?>" required>
          </div>

          <!-- Hora de encerramento -->
          <div class="col-md-3">
            <label class="form-label">Hora de encerramento</label>
            <input type="time" name="closing_time" class="form-control form-dark"
                   value="<?= htmlspecialchars($_POST['closing_time'] ?? '') ?>" required>
          </div>

          <!-- Imagem -->
          <div class="col-md-12">
            <label class="form-label">Imagem <span style="color:#555">(opcional)</span></label>
            <input type="file" name="image" class="form-control form-dark" accept="image/*">
          </div>

          <!-- Descrição -->
          <div class="col-12">
            <label class="form-label">Descrição</label>
            <textarea name="description" class="form-control form-dark" rows="4"
                      placeholder="Descrição da barraca..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
          </div>

        </div>

        <div class="d-flex gap-3 mt-4">
          <button type="submit" class="btn-roxo">
            <i class="bi bi-plus-circle me-2"></i>Criar Barraca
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