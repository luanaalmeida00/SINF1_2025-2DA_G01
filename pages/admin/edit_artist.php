<?php
include '../../includes/db.php';
include '../../includes/bll_artists.php';

// Validar id
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header('Location: manage_artists.php');
    exit;
}

$artista = getArtistById($pdo, $id);
if (!$artista) {
    header('Location: manage_artists.php');
    exit;
}

$errors          = [];
$success         = false;
$artistEventIds  = getArtistEvents($pdo, $id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name      = trim($_POST['name']      ?? '');
    $genre     = trim($_POST['genre']     ?? '');
    $country   = trim($_POST['country']   ?? '');
    $biography = trim($_POST['biography'] ?? '');
    // Pode ser um array (múltiplos eventos) ou vazio
    $eventIds  = array_filter(array_map('intval', (array) ($_POST['event_ids'] ?? [])));

    // Validações
    if ($name === '')    $errors[] = 'O nome é obrigatório.';
    if ($country === '') $errors[] = 'O país é obrigatório.';

    // Imagem
    $image = $artista['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext       = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $newName   = 'artist_' . $id . '_' . time() . '.' . $ext;
        $uploadDir = '../../images/artists/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $newName)) {
            $image = 'images/artists/' . $newName;
        } else {
            $errors[] = 'Erro ao fazer upload da imagem.';
        }
    }

    if (empty($errors)) {
        updateArtist($pdo, $id, [
            'name'      => $name,
            'genre'     => $genre,
            'country'   => $country,
            'biography' => $biography,
            'image'     => $image,
            'event_ids' => $eventIds,
        ]);
        $artista        = getArtistById($pdo, $id);
        $artistEventIds = getArtistEvents($pdo, $id);
        $success        = true;
    }
}

$concerts = getAllConcerts($pdo);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Artista – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>

<?php include '../../includes/header.php'; ?>

<section>
  <div class="container">

    <div class="d-flex align-items-center gap-3 mb-4">
      <a href="manage_artists.php" style="color:#6a0dad;text-decoration:none;">
        <i class="bi bi-arrow-left"></i> Gerir Artistas
      </a>
      <h2 style="margin:0;">Editar Artista</h2>
    </div>

    <!-- Feedback -->
    <?php if ($success): ?>
      <div class="alert-feedback alert-success-feedback">
        <i class="bi bi-check-circle-fill me-2"></i>Artista atualizado com sucesso.
      </div>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
      <div class="alert-feedback alert-error-feedback">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= implode('<br>', array_map('htmlspecialchars', $errors)) ?>
      </div>
    <?php endif; ?>

    <div class="form-card">
      <form action="edit_artist.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">

        <div class="row g-3">

          <!-- Nome -->
          <div class="col-md-8">
            <label class="form-label">Nome do artista</label>
            <input type="text" name="name" class="form-control form-dark"
                   value="<?= htmlspecialchars($artista['name']) ?>" required>
          </div>

          <!-- País -->
          <div class="col-md-4">
            <label class="form-label">País</label>
            <input type="text" name="country" class="form-control form-dark"
                   value="<?= htmlspecialchars($artista['country'] ?? '') ?>" required>
          </div>

          <!-- Género -->
          <div class="col-md-6">
            <label class="form-label">Género musical</label>
            <input type="text" name="genre" class="form-control form-dark"
                   value="<?= htmlspecialchars($artista['genre'] ?? '') ?>">
          </div>

          <!-- Eventos associados (múltipla seleção) -->
          <div class="col-md-6">
            <label class="form-label">Eventos associados <span style="color:#555">(opcional)</span></label>
            <select name="event_ids[]" class="form-control form-dark" multiple size="4">
              <?php foreach ($concerts as $concert): ?>
                <option value="<?= $concert['id'] ?>"
                  <?= in_array($concert['id'], $artistEventIds) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($concert['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <small style="color:#555;font-size:0.72rem">Ctrl+clique para selecionar vários</small>
          </div>

          <!-- Imagem -->
          <div class="col-md-12">
            <label class="form-label">Imagem <span style="color:#555">(deixa vazio para manter a atual)</span></label>
            <?php if ($artista['image']): ?>
              <div class="mb-2">
                <img src="../../<?= htmlspecialchars($artista['image']) ?>"
                     alt="Imagem atual" style="height:60px;border-radius:4px;border:1px solid #333;">
              </div>
            <?php endif; ?>
            <input type="file" name="image" class="form-control form-dark" accept="image/*">
          </div>

          <!-- Biografia -->
          <div class="col-12">
            <label class="form-label">Biografia</label>
            <textarea name="biography" class="form-control form-dark"
                      rows="5"><?= htmlspecialchars($artista['biography'] ?? '') ?></textarea>
          </div>

        </div>

        <div class="d-flex gap-3 mt-4">
          <button type="submit" class="btn-roxo">
            <i class="bi bi-pencil me-2"></i>Guardar Alterações
          </button>
          <a href="manage_artists.php" class="btn-outline-r">Cancelar</a>
        </div>

      </form>
    </div>

  </div>
</section>

<?php include '../../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>