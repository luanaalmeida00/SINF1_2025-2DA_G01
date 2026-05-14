<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Utilizador – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>

<?php
include '../includes/db.php';
include '../includes/header.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $pdo->prepare("
    SELECT u.*, r.name AS role_name, f.name AS faculty_name, f.acronym AS faculty_acronym
    FROM user u
    JOIN role r ON r.id = u.role_id
    LEFT JOIN faculty f ON f.id = u.faculty_id
    WHERE u.id = :id
");
$stmt->execute([':id' => $id]);
$user = $stmt->fetch();

if (!$user) {
    echo '<div class="container" style="padding:3rem 0"><p style="color:#aaa">Utilizador não encontrado.</p></div>';
    include '../../includes/footer.php';
    exit;
}

// Agenda pessoal
$stmtAgenda = $pdo->prepare("
    SELECT e.id, e.name, e.date_time, e.location, et.name AS type_name
    FROM personal_agenda pa
    JOIN event e ON e.id = pa.event_id
    JOIN event_type et ON et.id = e.event_type_id
    WHERE pa.user_id = :id
    ORDER BY e.date_time ASC
");
$stmtAgenda->execute([':id' => $id]);
$agenda = $stmtAgenda->fetchAll();

// Avaliações do utilizador
$stmtRatings = $pdo->prepare("
    SELECT re.score, re.comment, re.created_at, e.name AS event_name, e.id AS event_id, 'evento' AS type
    FROM rating_events re
    JOIN event e ON e.id = re.event_id
    WHERE re.user_id = :id
    UNION ALL
    SELECT rt.score, rt.comment, rt.created_at, t.name AS event_name, t.id AS event_id, 'barraca' AS type
    FROM rating_tent rt
    JOIN tent t ON t.id = rt.tent_id
    WHERE rt.user_id = :id
    ORDER BY created_at DESC
");
$stmtRatings->execute([':id' => $id]);
$ratings = $stmtRatings->fetchAll();

// Iniciais para avatar
$palavras = explode(' ', $user['name']);
$iniciais = '';
foreach ($palavras as $p) {
    $iniciais .= strtoupper($p[0]);
    if (strlen($iniciais) >= 2) break;
}

$monthMap = ['Jan'=>'Jan','Feb'=>'Fev','Mar'=>'Mar','Apr'=>'Abr',
             'May'=>'Mai','Jun'=>'Jun','Jul'=>'Jul','Aug'=>'Ago',
             'Sep'=>'Set','Oct'=>'Out','Nov'=>'Nov','Dec'=>'Dez'];
?>

<!-- Breadcrumb -->
<div class="admin-breadcrumb">
  <div class="container">
    <span>
      <a href="admin/dashboard.php" class="admin-bc-link"><i class="bi bi-shield-lock me-1"></i>Dashboard</a>
      <span class="admin-bc-sep">/</span>
      <a href="admin/manage_users.php" class="admin-bc-link">Gerir Utilizadores</a>
      <span class="admin-bc-sep">/</span>
      <?= htmlspecialchars($user['name']) ?>
    </span>
    <span class="admin-badge">Admin</span>
  </div>
</div>

<!-- Cabeçalho do utilizador -->
<section class="hero" style="padding:50px 0 40px;">
  <div class="container">
    <div class="row align-items-center g-4">

      <!-- Avatar / foto -->
      <div class="col-md-3 text-center">
        <?php if (!empty($user['profile_pic'])): ?>
          <img src="../<?= htmlspecialchars(str_replace('\\', '/', $user['profile_pic'])) ?>"
               class="artista-avatar-grande-img" alt="<?= htmlspecialchars($user['name']) ?>">
        <?php else: ?>
          <div class="artista-avatar-grande"><?= htmlspecialchars($iniciais) ?></div>
        <?php endif; ?>
      </div>

      <!-- Info principal -->
      <div class="col-md-9">
        <div class="d-flex align-items-center gap-2 mb-1">
          <?php if ($user['role_name'] === 'Administrador'): ?>
            <span class="role-badge role-admin"><i class="bi bi-shield-lock me-1"></i>Administrador</span>
          <?php else: ?>
            <span class="role-badge role-student"><i class="bi bi-person me-1"></i>Estudante</span>
          <?php endif; ?>
          <?php if ($user['state']): ?>
            <span class="state-badge state-active"><i class="bi bi-check-lg"></i> Ativo</span>
          <?php else: ?>
            <span class="state-badge state-inactive"><i class="bi bi-x-lg"></i> Inativo</span>
          <?php endif; ?>
        </div>

        <h1 style="font-size:2.2rem;font-weight:bold;margin:0.5rem 0">
          <?= htmlspecialchars($user['name']) ?>
        </h1>

        <p style="color:#6a0dad;font-size:0.85rem;margin-bottom:0.5rem">
          <i class="bi bi-envelope me-1"></i><?= htmlspecialchars($user['email']) ?>
        </p>

        <?php if ($user['faculty_name']): ?>
          <p style="color:#aaa;font-size:0.85rem;margin-bottom:0.5rem">
            <i class="bi bi-building me-1"></i><?= htmlspecialchars($user['faculty_acronym'] . ' – ' . $user['faculty_name']) ?>
          </p>
        <?php endif; ?>

        <?php if (!empty($user['bio'])): ?>
          <p style="color:#aaa;max-width:600px;margin-top:0.75rem">
            <?= htmlspecialchars($user['bio']) ?>
          </p>
        <?php endif; ?>

        <!-- Estatísticas rápidas -->
        <div class="d-flex gap-4 mt-3 flex-wrap">
          <div>
            <span style="font-size:1.3rem;font-weight:bold;color:#6a0dad"><?= count($agenda) ?></span><br>
            <small style="color:#666;font-size:0.72rem">EVENTOS NA AGENDA</small>
          </div>
          <div>
            <span style="font-size:1.3rem;font-weight:bold;color:#6a0dad"><?= count($ratings) ?></span><br>
            <small style="color:#666;font-size:0.72rem">AVALIAÇÕES</small>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<div class="container" style="padding:2rem 0 4rem;">
  <div class="row g-4">

    <!-- Agenda pessoal -->
    <div class="col-lg-6">
      <h2>Agenda Pessoal</h2>
      <?php if (empty($agenda)): ?>
        <p style="color:#aaa">Sem eventos na agenda.</p>
      <?php else: ?>
        <div class="d-flex flex-column gap-2">
          <?php foreach ($agenda as $ev):
            $typeCss = match((int)$ev['type_name']) {
                default => 'tipo-cultural'
            };
            $typeCss = match($ev['type_name']) {
                'Concerto'            => 'tipo-concerto',
                'Cerimónia Académica' => 'tipo-ceremonia',
                default               => 'tipo-cultural',
            };
            $dayLabel = str_replace(array_keys($monthMap), array_values($monthMap), date('j M · H\hi', strtotime($ev['date_time'])));
          ?>
            <a href="event_detail.php?id=<?= $ev['id'] ?>" class="evento-card">
              <span class="evento-tipo <?= $typeCss ?>"><?= htmlspecialchars($ev['type_name']) ?></span>
              <div class="evento-data"><i class="bi bi-calendar3 me-1"></i><?= $dayLabel ?></div>
              <div class="evento-nome"><?= htmlspecialchars($ev['name']) ?></div>
              <div class="evento-local"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($ev['location']) ?></div>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- Avaliações -->
    <div class="col-lg-6">
      <h2>Avaliações</h2>
      <?php if (empty($ratings)): ?>
        <p style="color:#aaa">Sem avaliações.</p>
      <?php else: ?>
        <div class="d-flex flex-column gap-2">
          <?php foreach ($ratings as $r):
            $dateLabel = str_replace(array_keys($monthMap), array_values($monthMap), date('j M Y · H\hi', strtotime($r['created_at'])));
          ?>
            <div class="rating-detail-card">
              <div style="padding:0.85rem 1rem;">
                <div class="d-flex align-items-center justify-content-between mb-1">
                  <span style="font-weight:bold;font-size:0.88rem"><?= htmlspecialchars($r['event_name']) ?></span>
                  <span class="tbl-tag"><?= $r['type'] === 'evento' ? 'Evento' : 'Barraca' ?></span>
                </div>
                <div class="rating-stars-display mb-1">
                  <?php for ($s = 1; $s <= 5; $s++): ?>
                    <i class="bi bi-star<?= $s <= $r['score'] ? '-fill' : '' ?>"></i>
                  <?php endfor; ?>
                  <span><?= $r['score'] ?> / 5</span>
                </div>
                <?php if (!empty($r['comment'])): ?>
                  <div class="rating-comment-body" style="margin-top:0.5rem">
                    "<?= htmlspecialchars($r['comment']) ?>"
                  </div>
                <?php endif; ?>
                <div class="rating-comment-meta mt-1">
                  <i class="bi bi-clock me-1"></i><?= $dateLabel ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

  </div>
</div>

<?php include '../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>