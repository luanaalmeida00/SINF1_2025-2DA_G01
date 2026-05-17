<?php
include '../../includes/db.php';
include '../../includes/bll_ratings.php';

$id   = isset($_GET['id'])   ? (int) $_GET['id']  : 0;
$type = isset($_GET['type']) ? $_GET['type']       : '';

if ($id <= 0 || !in_array($type, ['evento', 'barraca'])) {
    header('Location: manage_ratings.php');
    exit;
}

handleRatingDetailState($pdo, $id, $type);

$r = getRatingById($pdo, $id, $type);
if (!$r) {
    header('Location: manage_ratings.php');
    exit;
}

$d = prepararDetalheRating($pdo, $id, $type);
extract($d); // $r, $nav, $dateDisp, $color, $textColor, $typeCss
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detalhe de Avaliação – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>

<?php include '../../includes/header.php'; ?>

<!-- Breadcrumb -->
<div class="admin-breadcrumb">
  <div class="container">
    <span>
      <a href="dashboard.php" class="admin-bc-link"><i class="bi bi-shield-lock me-1"></i>Dashboard</a>
      <span class="admin-bc-sep">/</span>
      <a href="manage_ratings.php" class="admin-bc-link">Gerir Avaliações</a>
      <span class="admin-bc-sep">/</span>
      Detalhe
    </span>
    <span class="admin-badge">Admin</span>
  </div>
</div>

<div class="container" style="padding: 2.5rem 0 4rem;">

  <div class="dash-welcome">
    <div>
      <h1 class="dash-title"><i class="bi bi-star-fill me-2" style="color:#E9C46A"></i>Detalhe da Avaliação</h1>
      <p class="dash-subtitle">Informação completa sobre a avaliação e comentário associado.</p>
    </div>
    <?= renderRatingDetailStateButton($r, $id, $type) ?>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-7">

      <div class="rating-detail-card mb-3">

        <!-- User + score -->
        <div class="rating-detail-header">
          <?= renderRatingAvatar($r, $color, $textColor, '46px') ?>
          <div class="flex-grow-1">
            <div class="rating-detail-user"><?= htmlspecialchars($r['user_name']) ?></div>
            <div class="rating-detail-email"><?= htmlspecialchars($r['email']) ?></div>
          </div>
          <div class="text-end">
            <div class="rating-big-stars"><?= renderStarsHtml((int) $r['score']) ?></div>
            <div class="rating-big-num"><?= $r['score'] ?> / 5</div>
          </div>
        </div>

        <!-- Meta -->
        <div class="rating-detail-meta">
          <div class="rating-meta-row">
            <span class="rating-meta-label"><i class="bi bi-tag me-1"></i>Tipo</span>
            <span class="tbl-tag"><?= $type === 'evento' ? 'Evento' : 'Barraca' ?></span>
          </div>
          <div class="rating-meta-row">
            <span class="rating-meta-label"><i class="bi bi-calendar-event me-1"></i>Avaliado</span>
            <a href="<?= $type === 'evento' ? '../event_detail.php' : '../tent_detail.php' ?>?id=<?= $r['target_id'] ?>"
               class="rating-meta-link">
              <?= htmlspecialchars($r['target_name']) ?>
            </a>
          </div>
          <?php if ($r['location']): ?>
          <div class="rating-meta-row">
            <span class="rating-meta-label"><i class="bi bi-geo-alt me-1"></i>Local</span>
            <span class="rating-meta-val"><?= htmlspecialchars($r['location']) ?></span>
          </div>
          <?php endif; ?>
          <div class="rating-meta-row">
            <span class="rating-meta-label"><i class="bi bi-clock me-1"></i>Data</span>
            <span class="rating-meta-val"><?= $dateDisp ?></span>
          </div>
          <div class="rating-meta-row">
            <span class="rating-meta-label"><i class="bi bi-person me-1"></i>Utilizador</span>
            <a href="../user_detail.php?id=<?= $r['user_id'] ?>" class="rating-meta-link">
              <?= htmlspecialchars($r['user_name']) ?>
            </a>
          </div>
          <div class="rating-meta-row">
            <span class="rating-meta-label"><i class="bi bi-toggle-on me-1"></i>Estado</span>
            <?= renderRatingStateBadge($r['state']) ?>
          </div>
        </div>

        <!-- Comentário -->
        <div class="rating-comment-wrap" style="padding:1rem 1.25rem;border-top:1px solid #222">
          <div class="rating-panel-title">
            <i class="bi bi-chat-left-text me-2" style="color:#6a0dad"></i>Comentário
          </div>
          <?php if (!empty($r['comment'])): ?>
            <div class="rating-comment-body">"<?= htmlspecialchars($r['comment']) ?>"</div>
          <?php else: ?>
            <p style="color:#555;font-size:0.85rem;font-style:italic">Sem comentário.</p>
          <?php endif; ?>
        </div>

      </div>

      <!-- Navegação -->
      <div class="rating-nav">
        <?= renderRatingNavigation($nav, $type) ?>
      </div>

    </div>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>