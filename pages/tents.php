<?php
require_once '../includes/db.php';
$barracas = $pdo->query("
    SELECT t.*, f.name AS fac_name, f.acronym, f.color
    FROM tent t
    JOIN faculty f ON f.id = t.faculty_id
    ORDER BY f.name
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Barracas – Queima das Fitas do Porto 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>
  <?php include '../includes/header.php'; ?>

  <div class="page-header">
    <div class="container">
      <p style="color:#6a0dad;font-size:0.78rem;text-transform:uppercase;letter-spacing:0.15em;margin-bottom:0.4rem">Parque da Cidade · Porto · 3 a 9 de Maio de 2026</p>
      <h1>Todas as <span>Barracas</span></h1>
      <p class="mt-2"><?= count($barracas) ?> barracas das faculdades da UP — comida, bebida e boa disposição todas as noites.</p>
    </div>
  </div>

  <div class="stats-bar">
    <div class="container">
      <div class="row g-3">
        <div class="col-6 col-md-3"><div class="stat-num"><?= count($barracas) ?></div><div class="stat-lbl">Barracas</div></div>
        <div class="col-6 col-md-3"><div class="stat-num">7</div><div class="stat-lbl">Noites</div></div>
        <div class="col-6 col-md-3"><div class="stat-num">19h</div><div class="stat-lbl">Abertura Mais Cedo</div></div>
        <div class="col-6 col-md-3"><div class="stat-num">4h</div><div class="stat-lbl">Encerramento Mais Tarde</div></div>
      </div>
    </div>
  </div>

  <div class="info-bar">
    <div class="container">
      <div class="d-flex align-items-center gap-2" style="font-size:0.82rem;color:#888">
        <i class="bi bi-geo-alt-fill" style="color:#6a0dad"></i>
        <span>Todas as barracas estão localizadas no <strong style="color:#f0f0f0">Recinto do Parque da Cidade</strong>, Porto — acesso gratuito durante o festival.</span>
      </div>
    </div>
  </div>

  <section>
    <div class="container">
      <h2>Barracas das Faculdades</h2>
      <div class="row g-3">
        <?php foreach ($barracas as $b):
          $corTexto = in_array($b['color'], ['#E9C46A','#F4A261']) ? '#111' : '#fff';
        ?>
        <div class="col-12 col-sm-6 col-lg-3">
          <div class="barraca-full-card">
            <div class="barraca-full-topo" style="background:<?= htmlspecialchars($b['color']) ?>;color:<?= $corTexto ?>">
              <?= htmlspecialchars($b['acronym']) ?>
            </div>
            <div class="barraca-full-body">
              <div class="barraca-full-nome"><?= htmlspecialchars($b['name']) ?></div>
              <div class="barraca-full-meta"><i class="bi bi-clock"></i>Aberta das <?= substr($b['opening_time'],0,5) ?>h às <?= substr($b['closing_time'],0,5) ?>h</div>
              <div class="barraca-full-meta"><i class="bi bi-people"></i><?= htmlspecialchars($b['fac_name']) ?></div>
              <div class="barraca-full-meta"><i class="bi bi-geo-alt"></i><?= htmlspecialchars($b['location']) ?></div>
              <div class="barraca-full-hora"><i class="bi bi-calendar3 me-1"></i>3 a 9 de Maio · Todas as noites</div>
              <a href="barraca.php?id=<?= $b['id'] ?>" class="btn-detalhes">Ver Detalhes</a>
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