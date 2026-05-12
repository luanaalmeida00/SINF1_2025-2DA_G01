<?php
require_once '../includes/db.php';
$eventos = $pdo->query("
    SELECT e.*, et.name AS tipo
    FROM event e
    JOIN event_type et ON et.id = e.event_type_id
    ORDER BY e.date_time
")->fetchAll();

// Agrupar por dia
$porDia = [];
foreach ($eventos as $ev) {
    $dia = date('Y-m-d', strtotime($ev['date_time']));
    $porDia[$dia][] = $ev;
}

$tipoClasse = [
    'Concerto'            => 'tipo-concerto',
    'Cerimónia Académica' => 'tipo-ceremonia',
    'Atividade Cultural'  => 'tipo-cultural',
];
$diasPT = ['Sunday'=>'Domingo','Monday'=>'Segunda-feira','Tuesday'=>'Terça-feira','Wednesday'=>'Quarta-feira','Thursday'=>'Quinta-feira','Friday'=>'Sexta-feira','Saturday'=>'Sábado'];
$mesesPT = ['01'=>'Janeiro','02'=>'Fevereiro','03'=>'Março','04'=>'Abril','05'=>'Maio','06'=>'Junho','07'=>'Julho','08'=>'Agosto','09'=>'Setembro','10'=>'Outubro','11'=>'Novembro','12'=>'Dezembro'];
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Eventos – Queima das Fitas do Porto 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>
  <?php include '../includes/header.php'; ?>

  <div class="page-header">
    <div class="container">
      <p style="color:#6a0dad;font-size:0.78rem;text-transform:uppercase;letter-spacing:0.15em;margin-bottom:0.4rem">Porto · 3 a 9 de Maio de 2026</p>
      <h1>Todos os <span>Eventos</span></h1>
      <p class="mt-2"><?= count($eventos) ?> eventos em 7 dias — concertos, cerimónias e actividades culturais.</p>
    </div>
  </div>

  <div class="stats-bar">
    <div class="container">
      <div class="row g-3">
        <div class="col-6 col-md-3"><div class="stat-num"><?= count($eventos) ?></div><div class="stat-lbl">Eventos</div></div>
        <div class="col-6 col-md-3"><div class="stat-num"><?= count(array_filter($eventos, fn($e) => $e['tipo']==='Concerto')) ?></div><div class="stat-lbl">Concertos</div></div>
        <div class="col-6 col-md-3"><div class="stat-num"><?= count(array_filter($eventos, fn($e) => $e['tipo']==='Cerimónia Académica')) ?></div><div class="stat-lbl">Cerimónias</div></div>
        <div class="col-6 col-md-3"><div class="stat-num"><?= count(array_filter($eventos, fn($e) => $e['tipo']==='Atividade Cultural')) ?></div><div class="stat-lbl">Culturais</div></div>
      </div>
    </div>
  </div>

  <div class="filtro-bar">
    <div class="container">
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <span style="font-size:0.78rem;color:#666">Filtrar:</span>
        <button class="filtro-btn activo" onclick="filtrar(this,'todos')">Todos</button>
        <button class="filtro-btn" onclick="filtrar(this,'concerto')">Concertos</button>
        <button class="filtro-btn" onclick="filtrar(this,'ceremonia')">Cerimónias</button>
        <button class="filtro-btn" onclick="filtrar(this,'cultural')">Culturais</button>
        <div class="ms-auto">
          <input class="search-input" type="text" placeholder="🔍  Pesquisar evento..." id="searchInput" oninput="pesquisar()">
        </div>
      </div>
    </div>
  </div>

  <section>
    <div class="container">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h2>Programa Completo</h2>
        <span style="font-size:0.8rem;color:#555" id="countLabel"><?= count($eventos) ?> eventos</span>
      </div>

      <?php foreach ($porDia as $dia => $evsDia):
        $ts = strtotime($dia);
        $diaSemana = $diasPT[date('l', $ts)];
        $numDia = date('j', $ts);
        $mes = $mesesPT[date('m', $ts)];
      ?>
      <div class="dia-header dia-sep">
        <div class="dia-header-data"><?= "$diaSemana, $numDia de $mes" ?></div>
        <div class="dia-header-info"><?= count($evsDia) ?> evento<?= count($evsDia)!==1?'s':'' ?></div>
      </div>
      <div class="d-flex flex-column gap-2 mb-2">
        <?php foreach ($evsDia as $ev):
          $tipoKey = strtolower(str_replace(['ó','ê','â'], ['o','e','a'], $ev['tipo']));
          $tipoKey = preg_replace('/[^a-z]/', '', $tipoKey); // ex: "ceremonia", "concerto", "atividadecultural"
          if (str_contains($tipoKey, 'cultural')) $tipoKey = 'cultural';
          if (str_contains($tipoKey, 'cerim'))    $tipoKey = 'ceremonia';
          if (str_contains($tipoKey, 'concerto')) $tipoKey = 'concerto';
          $classe = $tipoClasse[$ev['tipo']] ?? 'tipo-cultural';
        ?>
        <div class="evento-col" data-tipo="<?= $tipoKey ?>" data-nome="<?= htmlspecialchars(strtolower($ev['name'])) ?>">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora"><?= date('H\hi', strtotime($ev['date_time'])) ?></div>
            <span class="evento-tipo <?= $classe ?>"><?= htmlspecialchars($ev['tipo']) ?></span>
            <div class="flex-grow-1">
              <div class="card-nome"><?= htmlspecialchars($ev['name']) ?></div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($ev['location']) ?></div>
            </div>
            <a href="evento.php?id=<?= $ev['id'] ?>" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endforeach; ?>

      <div id="semResultados" class="text-center py-5" style="display:none">
        <i class="bi bi-calendar-x" style="font-size:2rem;color:#333"></i>
        <p class="mt-2" style="color:#555;font-size:0.9rem">Nenhum evento encontrado.</p>
      </div>
    </div>
  </section>

  <?php include '../includes/footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    let filtroActivo = 'todos';
    function filtrar(btn, tipo) {
      document.querySelectorAll('.filtro-btn').forEach(b => b.classList.remove('activo'));
      btn.classList.add('activo'); filtroActivo = tipo; aplicarFiltros();
    }
    function pesquisar() { aplicarFiltros(); }
    function aplicarFiltros() {
      const termo = document.getElementById('searchInput').value.toLowerCase();
      let n = 0;
      document.querySelectorAll('.evento-col').forEach(ev => {
        const t = ev.dataset.tipo, nm = ev.dataset.nome;
        const ok = (filtroActivo==='todos' || t===filtroActivo) && (!termo || nm.includes(termo));
        ev.style.display = ok ? '' : 'none';
        if (ok) n++;
      });
      document.querySelectorAll('.dia-header').forEach(dh => {
        const next = dh.nextElementSibling;
        dh.style.display = (next && [...next.querySelectorAll('.evento-col')].some(ev => ev.style.display!=='none')) ? '' : 'none';
      });
      document.getElementById('countLabel').textContent = n + ' evento' + (n!==1?'s':'');
      document.getElementById('semResultados').style.display = n===0 ? 'block' : 'none';
    }
  </script>
</body>
</html>