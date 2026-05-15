<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Evento – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>

<?php include '../includes/header.php'; ?>

<?php
include '../includes/db.php';
include '../includes/dal_events.php';
include '../includes/bll_events.php';

/* Vai buscar o id do evento que vem no URL */
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

/* Chama a BLL para ir buscar os dados */
$evento   = getEventDetail($pdo, $id);
$artistas = getEventArtistsWithIniciais($pdo, $id);
$rating   = getEventRating($pdo, $id);

/* Se o evento não existir, mostra mensagem de erro */
if (!$evento) {
    echo '<div class="container" style="padding:3rem 0"><p style="color:#aaa">Evento não encontrado.</p></div>';
    include '../includes/footer.php';
    exit;
}
?>

<!-- Cabeçalho com informação principal do evento -->
<section class="hero" style="padding: 50px 0 40px;">
  <div class="container">
    <div class="row align-items-center g-4">

      <!-- Imagem ou ícone do evento -->
      <div class="col-md-3 text-center">
        <?php if (!empty($evento['image'])): ?>
          <img src="../<?= $evento['image'] ?>" class="artista-avatar-grande-img">
        <?php else: ?>
          <div class="artista-avatar-grande">
            <?php if ($evento['event_type_id'] == 2): ?>
              <i class="bi bi-music-note-beamed"></i>
            <?php elseif ($evento['event_type_id'] == 1): ?>
              <i class="bi bi-mortarboard"></i>
            <?php else: ?>
              <i class="bi bi-star"></i>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- Nome, tipo, data, local e descrição -->
      <div class="col-md-9">
        <span class="evento-tipo <?= $evento['badge_class'] ?>">
          <?= htmlspecialchars($evento['tipo_nome']) ?>
        </span>
        <h1 style="font-size:2.2rem;font-weight:bold;margin-top:0.5rem;">
          <?= htmlspecialchars($evento['name']) ?>
        </h1>

        <!-- Data e local -->
        <p style="color:#6a0dad;font-size:0.9rem;margin-bottom:0.25rem;">
          <i class="bi bi-calendar3 me-1"></i>
          <?= date('d \d\e F \d\e Y · H\hi', strtotime($evento['date_time'])) ?>
        </p>
        <p style="color:#aaa;font-size:0.9rem;margin-bottom:0.25rem;">
          <i class="bi bi-geo-alt me-1"></i>
          <?= htmlspecialchars($evento['location']) ?>
        </p>

        <!-- Barraca associada, se existir -->
        <?php if (!empty($evento['barraca_nome'])): ?>
          <p style="color:#aaa;font-size:0.9rem;margin-bottom:0.25rem;">
            <i class="bi bi-house me-1"></i>
            <?= htmlspecialchars($evento['barraca_nome']) ?>
          </p>
        <?php endif; ?>

        <!-- Avaliação média -->
        <?php if ($rating['total'] > 0): ?>
          <p class="evento-rating mt-2" style="border:none;padding:0;">
            <i class="bi bi-star-fill"></i>
            <?= number_format($rating['media'], 1) ?> / 5
            <span style="color:#666;font-size:0.75rem;">(<?= $rating['total'] ?> avaliações)</span>
          </p>
        <?php endif; ?>

        <!-- Descrição -->
        <p class="mt-3" style="color:#aaa;max-width:600px;">
          <?= htmlspecialchars($evento['description']) ?>
        </p>
      </div>

    </div>
  </div>
</section>

<!-- Artistas do evento, se existirem -->
<?php if (!empty($artistas)): ?>
<section style="background:#161616;border-top:1px solid #222;border-bottom:1px solid #222">
  <div class="container">
    <h2>Artistas</h2>
    <div class="row g-2">
      <?php foreach ($artistas as $artista): ?>
        <div class="col-md-6 col-lg-4">
          <a href="artist_detail.php?id=<?= $artista['id'] ?>" class="artista-item">
            <?php if (!empty($artista['image'])): ?>
              <img src="../<?= $artista['image'] ?>" style="width:40px;height:40px;border-radius:50%;object-fit:cover;flex-shrink:0;">
            <?php else: ?>
              <div class="artista-sigla"><?= htmlspecialchars($artista['iniciais']) ?></div>
            <?php endif; ?>
            <div>
              <div class="artista-nome"><?= htmlspecialchars($artista['name']) ?></div>
              <div class="artista-genero"><?= htmlspecialchars($artista['genre']) ?></div>
            </div>
            <span class="artista-flag" style="margin-left:auto;">
              <i class="bi bi-arrow-right" style="color:#6a0dad;"></i>
            </span>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>