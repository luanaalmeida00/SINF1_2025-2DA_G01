<?php
require_once '../includes/db.php';
$faculdades = $pdo->query("
    SELECT f.*, t.opening_time, t.closing_time
    FROM faculty f
    LEFT JOIN tent t ON t.faculty_id = f.id
    ORDER BY f.name
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Faculdades – Queima das Fitas do Porto 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>
  <?php include '../includes/header.php'; ?>

  <div class="page-header">
    <div class="container">
      <p style="color:#6a0dad;font-size:0.78rem;text-transform:uppercase;letter-spacing:0.15em;margin-bottom:0.4rem">Universidade do Porto · Queima das Fitas 2026</p>
      <h1>Todas as <span>Faculdades</span></h1>
      <p class="mt-2"><?= count($faculdades) ?> faculdades da Universidade do Porto participam na Queima das Fitas 2026.</p>
    </div>
  </div>

  <div class="stats-bar">
    <div class="container">
      <div class="row g-3">
        <div class="col-6 col-md-3"><div class="stat-num"><?= count($faculdades) ?></div><div class="stat-lbl">Faculdades</div></div>
        <div class="col-6 col-md-3"><div class="stat-num">32 000</div><div class="stat-lbl">Alunos</div></div>
        <div class="col-6 col-md-3"><div class="stat-num"><?= count($faculdades) ?></div><div class="stat-lbl">Barracas</div></div>
        <div class="col-6 col-md-3"><div class="stat-num">1908</div><div class="stat-lbl">Ano de Fundação da UP</div></div>
      </div>
    </div>
  </div>

  <section>
    <div class="container">
      <h2>Faculdades Participantes</h2>
      <div class="row g-3">
        <?php foreach ($faculdades as $f): ?>
        <div class="col-12 col-sm-6 col-lg-3">
          <div class="fac-card">
            <div class="fac-topo" style="background:<?= htmlspecialchars($f['color']) ?>;color:<?= in_array($f['color'], ['#E9C46A','#F4A261']) ? '#111' : '#fff' ?>">
              <?= htmlspecialchars($f['acronym']) ?>
            </div>
            <div class="fac-body">
              <div class="fac-nome"><?= htmlspecialchars($f['name']) ?></div>
              <div class="fac-sigla-label">Universidade do Porto</div>
              <div class="fac-meta"><i class="bi bi-info-circle"></i><?= htmlspecialchars($f['description']) ?></div>
              <?php if ($f['opening_time']): ?>
              <div class="fac-alunos"><i class="bi bi-shop me-1"></i>Barraca: Aberta <?= substr($f['opening_time'],0,5) ?>h – <?= substr($f['closing_time'],0,5) ?>h</div>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php include '../includes/footer.php'; ?>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>