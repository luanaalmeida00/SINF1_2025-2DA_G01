<?php
include '../../includes/db.php';
include '../../includes/bll_ratings.php';

$id   = isset($_GET['id'])   ? (int) $_GET['id']   : 0;
$type = isset($_GET['type']) ? $_GET['type']        : '';

if ($id <= 0 || !in_array($type, ['evento', 'barraca'])) {
    header('Location: manage_ratings.php');
    exit;
}

// Handler de estado
if (isset($_GET['delete_id'])) {
    if ($type === 'evento')  setRatingEventState($pdo, $id, 0);
    if ($type === 'barraca') setRatingTentState($pdo, $id, 0);
    header("Location: rating_detail.php?id=$id&type=$type");
    exit;
}
if (isset($_GET['restore_id'])) {
    if ($type === 'evento')  setRatingEventState($pdo, $id, 1);
    if ($type === 'barraca') setRatingTentState($pdo, $id, 1);
    header("Location: rating_detail.php?id=$id&type=$type");
    exit;
}

// Buscar avaliação
if ($type === 'evento') {
    $stmt = $pdo->prepare("
        SELECT re.id, re.score, re.comment, re.created_at, re.state,
               u.id AS user_id, u.name AS user_name, u.email, u.profile_pic,
               e.id AS target_id, e.name AS target_name, e.date_time, e.location,
               et.name AS type_name,
               'evento' AS type
        FROM rating_events re
        JOIN user u  ON u.id  = re.user_id
        JOIN event e ON e.id  = re.event_id
        JOIN event_type et ON et.id = e.event_type_id
        WHERE re.id = :id
    ");
} else {
    $stmt = $pdo->prepare("
        SELECT rt.id, rt.score, rt.comment, rt.created_at, rt.state,
               u.id AS user_id, u.name AS user_name, u.email, u.profile_pic,
               t.id AS target_id, t.name AS target_name, NULL AS date_time, t.location,
               'Barraca' AS type_name,
               'barraca' AS type
        FROM rating_tent rt
        JOIN user u ON u.id  = rt.user_id
        JOIN tent t ON t.id  = rt.tent_id
        WHERE rt.id = :id
    ");
}
$stmt->execute([':id' => $id]);
$r = $stmt->fetch();

if (!$r) {
    header('Location: manage_ratings.php');
    exit;
}

// Navegação: anterior e próxima do mesmo tipo
$navStmt = $pdo->query(
    $type === 'evento'
        ? "SELECT id FROM rating_events ORDER BY created_at DESC"
        : "SELECT id FROM rating_tent   ORDER BY created_at DESC"
);
$allIds   = array_column($navStmt->fetchAll(), 'id');
$pos      = array_search($id, $allIds);
$prevId   = $pos > 0                    ? $allIds[$pos - 1] : null;
$nextId   = $pos < count($allIds) - 1  ? $allIds[$pos + 1] : null;
$total    = count($allIds);

// Iniciais
$palavras = explode(' ', $r['user_name']);
$iniciais = implode('', array_map(fn($w) => strtoupper($w[0]), array_slice($palavras, 0, 2)));

$colors    = ['#457B9D','#6a0dad','#E9C46A','#8338EC','#2A9D8F','#06A77D','#F4A261','#E63946'];
$color     = $colors[crc32($r['user_name']) % count($colors)];
$textColor = in_array($color, ['#E9C46A','#F4A261']) ? '#111' : '#fff';

$monthMap = ['Jan'=>'Jan','Feb'=>'Fev','Mar'=>'Mar','Apr'=>'Abr',
             'May'=>'Mai','Jun'=>'Jun','Jul'=>'Jul','Aug'=>'Ago',
             'Sep'=>'Set','Oct'=>'Out','Nov'=>'Nov','Dec'=>'Dez'];

$dateDisp = str_replace(
    array_keys($monthMap), array_values($monthMap),
    (new DateTime($r['created_at']))->format('j \d\e F \d\e Y · H\hi')
);

$typeCss = match($r['type_name']) {
    'Concerto'            => 'tipo-concerto',
    'Cerimónia Académica' => 'tipo-ceremonia',
    'Barraca'             => 'tipo-ceremonia',
    default               => 'tipo-cultural',
};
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
      <a href="admin/manage_ratings.php" class="admin-bc-link">Gerir Avaliações</a>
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
    <!-- Botão de estado -->
    <?php if ($r['state']): ?>
      <a href="rating_detail.php?id=<?= $id ?>&type=<?= $type ?>&delete_id=<?= $id ?>"
         class="btn-danger"><i class="bi bi-x-lg me-2"></i>Desativar</a>
    <?php else: ?>
      <a href="rating_detail.php?id=<?= $id ?>&type=<?= $type ?>&restore_id=<?= $id ?>"
         class="btn-roxo"><i class="bi bi-check-lg me-2"></i>Ativar</a>
    <?php endif; ?>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-7">

      <div class="rating-detail-card mb-3">

        <!-- User + score -->
        <div class="rating-detail-header">
          <?php if (!empty($r['profile_pic'])): ?>
            <img src="../../<?= htmlspecialchars(str_replace('\\', '/', $r['profile_pic'])) ?>"
                 alt="<?= htmlspecialchars($r['user_name']) ?>"
                 style="width:46px;height:46px;border-radius:50%;object-fit:cover;border:2px solid <?= $color ?>;flex-shrink:0">
          <?php else: ?>
            <div class="rating-detail-avatar"
                 style="background:<?= $color ?>;color:<?= $textColor ?>">
              <?= $iniciais ?>
            </div>
          <?php endif; ?>
          <div class="flex-grow-1">
            <div class="rating-detail-user"><?= htmlspecialchars($r['user_name']) ?></div>
            <div class="rating-detail-email"><?= htmlspecialchars($r['email']) ?></div>
          </div>
          <div class="text-end">
            <div class="rating-big-stars">
              <?php for ($s = 1; $s <= 5; $s++): ?>
                <i class="bi bi-star<?= $s <= $r['score'] ? '-fill' : '' ?>"></i>
              <?php endfor; ?>
            </div>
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
            <?php if ($r['state']): ?>
              <span class="state-badge state-active"><i class="bi bi-check-lg"></i> Ativa</span>
            <?php else: ?>
              <span class="state-badge state-inactive"><i class="bi bi-x-lg"></i> Inativa</span>
            <?php endif; ?>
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
        <?php if ($prevId): ?>
          <a href="rating_detail.php?id=<?= $prevId ?>&type=<?= $type ?>" class="rating-nav-btn">
            <i class="bi bi-chevron-left me-1"></i>Anterior
          </a>
        <?php else: ?>
          <span class="rating-nav-btn" style="color:#333;cursor:default">
            <i class="bi bi-chevron-left me-1"></i>Anterior
          </span>
        <?php endif; ?>

        <span class="rating-nav-pos"><?= $pos + 1 ?> de <?= $total ?></span>

        <?php if ($nextId): ?>
          <a href="rating_detail.php?id=<?= $nextId ?>&type=<?= $type ?>" class="rating-nav-btn">
            Próxima <i class="bi bi-chevron-right ms-1"></i>
          </a>
        <?php else: ?>
          <span class="rating-nav-btn" style="color:#333;cursor:default">
            Próxima <i class="bi bi-chevron-right ms-1"></i>
          </span>
        <?php endif; ?>
      </div>

    </div>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>