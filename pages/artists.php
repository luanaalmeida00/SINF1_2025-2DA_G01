<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Artistas – Queima das Fitas do Porto 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
  <style>
    /* ── partilhado entre todas as páginas de listagem ── */
    .page-header { background:#000; border-bottom:1px solid #333; padding:2.5rem 0 1.75rem; }
    .page-header h1 { font-size:2rem; font-weight:bold; }
    .page-header h1 span { color:#6a0dad; }
    .page-header > .container > p { color:#aaa; font-size:0.88rem; }
 
    .stats-bar { background:#161616; border-top:1px solid #222; border-bottom:1px solid #222; padding:1.5rem 0; text-align:center; }
    .stat-num { font-size:1.8rem; font-weight:bold; color:#6a0dad; line-height:1; }
    .stat-lbl { font-size:0.65rem; color:#666; text-transform:uppercase; letter-spacing:0.08em; margin-top:0.15rem; }
 
    .filtro-bar { background:#161616; border-bottom:1px solid #222; padding:0.85rem 0; }
    .filtro-btn { border:1px solid #333; background:transparent; color:#aaa; padding:0.3rem 0.9rem; border-radius:20px; font-size:0.8rem; cursor:pointer; transition:all 0.2s; }
    .filtro-btn:hover, .filtro-btn.activo { border-color:#6a0dad; background:#6a0dad; color:#fff; }
    .search-input { background:#1a1a1a; border:1px solid #333; color:#f0f0f0; border-radius:4px; padding:0.35rem 0.75rem; font-size:0.85rem; width:220px; }
    .search-input:focus { outline:none; border-color:#6a0dad; }
    .search-input::placeholder { color:#555; }
 
    /* ── cards de artista ── */
    .lista-card { background:#1a1a1a; border:1px solid #2a2a2a; border-radius:6px; padding:1.1rem; transition:border-color 0.2s, transform 0.15s; height:100%; }
    .lista-card:hover { border-color:#6a0dad; transform:translateY(-2px); }
    .avatar { width:48px; height:48px; border-radius:50%; background:#6a0dad; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:bold; font-size:0.85rem; flex-shrink:0; }
    .card-nome { font-weight:bold; font-size:0.95rem; margin-bottom:0.1rem; }
    .card-sub { font-size:0.72rem; color:#888; }
    .card-pais { font-size:0.75rem; color:#666; }
    .card-data { font-size:0.72rem; color:#6a0dad; margin-top:0.5rem; }
    .btn-ver { border:1px solid #6a0dad; color:#6a0dad; background:transparent; border-radius:4px; padding:0.3rem 0.9rem; font-size:0.78rem; text-decoration:none; transition:all 0.2s; white-space:nowrap; }
    .btn-ver:hover { background:#6a0dad; color:#fff; }
  </style>

</head>
<body>

  <?php include '../includes/header.php'; ?>

  <div class="page-header">
    <div class="container">
      <p style="color:#6a0dad;font-size:0.78rem;text-transform:uppercase;letter-spacing:0.15em;margin-bottom:0.4rem">Porto · 3 a 9 de Maio de 2026</p>
      <h1>Todos os <span>Artistas</span></h1>
      <p class="mt-2">16 artistas nacionais e internacionais em 7 dias de festival.</p>
    </div>
  </div>

  <div class="stats-bar">
    <div class="container">
      <div class="row g-3">
        <div class="col-6 col-md-3"><div class="stat-num">16</div><div class="stat-lbl">Artistas</div></div>
        <div class="col-6 col-md-3"><div class="stat-num">8</div><div class="stat-lbl">Países</div></div>
        <div class="col-6 col-md-3"><div class="stat-num">3</div><div class="stat-lbl">Portugueses</div></div>
        <div class="col-6 col-md-3"><div class="stat-num">21</div><div class="stat-lbl">Concertos</div></div>
      </div>
    </div>
  </div>

  <div class="filtro-bar">
    <div class="container">
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <span style="font-size:0.78rem;color:#666">Filtrar:</span>
        <button class="filtro-btn activo" onclick="filtrar(this,'todos')">Todos</button>
        <button class="filtro-btn" onclick="filtrar(this,'pop')">Pop</button>
        <button class="filtro-btn" onclick="filtrar(this,'rock')">Rock / Metal</button>
        <button class="filtro-btn" onclick="filtrar(this,'electronic')">Eletrónica</button>
        <button class="filtro-btn" onclick="filtrar(this,'pt')">🇵🇹 Portugueses</button>
        <div class="ms-auto">
          <input class="search-input" type="text" placeholder="🔍  Pesquisar artista..." id="searchInput" oninput="pesquisar()">
        </div>
      </div>
    </div>
  </div>

  <section>
    <div class="container">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Alinhamento 2026</h2>
        <span style="font-size:0.8rem;color:#555" id="countLabel">16 artistas</span>
      </div>
      <div class="row g-3" id="artistasGrid">

        <div class="col-12 col-sm-6 col-lg-4 artista-col" data-genero="funk pop" data-pais="br" data-nome="mc melody">
          <div class="lista-card">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="avatar">MM</div>
              <div><div class="card-nome">MC Melody</div><div class="card-sub">Funk Carioca / Pop</div><div class="card-pais">🇧🇷 Brasil</div></div>
            </div>
            <div class="card-data"><i class="bi bi-calendar3 me-1"></i>3 Mai · Palco Principal</div>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <small style="color:#555"><i class="bi bi-music-note-beamed me-1"></i>1 concerto</small>
              <a href="artista.php?id=1" class="btn-ver">Ver Detalhes</a>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 artista-col" data-genero="soul afro" data-pais="pt" data-nome="dino d'santiago">
          <div class="lista-card">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="avatar">DD</div>
              <div><div class="card-nome">Dino d'Santiago</div><div class="card-sub">Afrohouse / Soul</div><div class="card-pais">🇵🇹 Portugal</div></div>
            </div>
            <div class="card-data"><i class="bi bi-calendar3 me-1"></i>4 Mai · Palco Secundário</div>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <small style="color:#555"><i class="bi bi-music-note-beamed me-1"></i>1 concerto</small>
              <a href="artista.php?id=2" class="btn-ver">Ver Detalhes</a>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 artista-col" data-genero="rock metal" data-pais="us" data-nome="metallica">
          <div class="lista-card">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="avatar" style="background:#c0392b">MT</div>
              <div><div class="card-nome">Metallica</div><div class="card-sub">Heavy Metal</div><div class="card-pais">🇺🇸 Estados Unidos</div></div>
            </div>
            <div class="card-data"><i class="bi bi-calendar3 me-1"></i>5 Mai · Palco Principal</div>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <small style="color:#555"><i class="bi bi-music-note-beamed me-1"></i>1 concerto</small>
              <a href="artista.php?id=3" class="btn-ver">Ver Detalhes</a>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 artista-col" data-genero="pop flamenco" data-pais="es" data-nome="rosalía">
          <div class="lista-card">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="avatar" style="background:#e74c3c">RO</div>
              <div><div class="card-nome">Rosalía</div><div class="card-sub">Flamenco Pop</div><div class="card-pais">🇪🇸 Espanha</div></div>
            </div>
            <div class="card-data"><i class="bi bi-calendar3 me-1"></i>4 Mai · Palco Principal</div>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <small style="color:#555"><i class="bi bi-music-note-beamed me-1"></i>1 concerto</small>
              <a href="artista.php?id=4" class="btn-ver">Ver Detalhes</a>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 artista-col" data-genero="pop" data-pais="pt" data-nome="carolina deslandes">
          <div class="lista-card">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="avatar" style="background:#8e44ad">CD</div>
              <div><div class="card-nome">Carolina Deslandes</div><div class="card-sub">Pop Português</div><div class="card-pais">🇵🇹 Portugal</div></div>
            </div>
            <div class="card-data"><i class="bi bi-calendar3 me-1"></i>6 Mai · Palco Secundário</div>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <small style="color:#555"><i class="bi bi-music-note-beamed me-1"></i>1 concerto</small>
              <a href="artista.php?id=5" class="btn-ver">Ver Detalhes</a>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 artista-col" data-genero="pop rnb" data-pais="us" data-nome="bruno mars">
          <div class="lista-card">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="avatar">BM</div>
              <div><div class="card-nome">Bruno Mars</div><div class="card-sub">Pop / R&amp;B</div><div class="card-pais">🇺🇸 Estados Unidos</div></div>
            </div>
            <div class="card-data"><i class="bi bi-calendar3 me-1"></i>6 Mai · Palco Principal</div>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <small style="color:#555"><i class="bi bi-music-note-beamed me-1"></i>1 concerto</small>
              <a href="artista.php?id=6" class="btn-ver">Ver Detalhes</a>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 artista-col" data-genero="pop alternative" data-pais="us" data-nome="billie eilish">
          <div class="lista-card">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="avatar" style="background:#1d8348">BE</div>
              <div><div class="card-nome">Billie Eilish</div><div class="card-sub">Alternative Pop</div><div class="card-pais">🇺🇸 Estados Unidos</div></div>
            </div>
            <div class="card-data"><i class="bi bi-calendar3 me-1"></i>7 Mai · Palco Principal</div>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <small style="color:#555"><i class="bi bi-music-note-beamed me-1"></i>1 concerto</small>
              <a href="artista.php?id=7" class="btn-ver">Ver Detalhes</a>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 artista-col" data-genero="axe pop" data-pais="br" data-nome="ivete sangalo">
          <div class="lista-card">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="avatar" style="background:#f39c12">IS</div>
              <div><div class="card-nome">Ivete Sangalo</div><div class="card-sub">Axé / Pop</div><div class="card-pais">🇧🇷 Brasil</div></div>
            </div>
            <div class="card-data"><i class="bi bi-calendar3 me-1"></i>7 Mai · Palco Secundário</div>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <small style="color:#555"><i class="bi bi-music-note-beamed me-1"></i>1 concerto</small>
              <a href="artista.php?id=8" class="btn-ver">Ver Detalhes</a>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 artista-col" data-genero="pop experimental" data-pais="pt" data-nome="conan osiris">
          <div class="lista-card">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="avatar" style="background:#6c3483">CO</div>
              <div><div class="card-nome">Conan Osiris</div><div class="card-sub">Pop Experimental</div><div class="card-pais">🇵🇹 Portugal</div></div>
            </div>
            <div class="card-data"><i class="bi bi-calendar3 me-1"></i>5 Mai · Palco Secundário</div>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <small style="color:#555"><i class="bi bi-music-note-beamed me-1"></i>1 concerto</small>
              <a href="artista.php?id=9" class="btn-ver">Ver Detalhes</a>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 artista-col" data-genero="rnb alternative" data-pais="ca" data-nome="the weeknd">
          <div class="lista-card">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="avatar">TW</div>
              <div><div class="card-nome">The Weeknd</div><div class="card-sub">Alternative R&amp;B</div><div class="card-pais">🇨🇦 Canadá</div></div>
            </div>
            <div class="card-data"><i class="bi bi-calendar3 me-1"></i>8 Mai · Palco Principal</div>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <small style="color:#555"><i class="bi bi-music-note-beamed me-1"></i>1 concerto</small>
              <a href="artista.php?id=10" class="btn-ver">Ver Detalhes</a>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 artista-col" data-genero="latin trap reggaeton" data-pais="pr" data-nome="bad bunny">
          <div class="lista-card">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="avatar" style="background:#e67e22">BB</div>
              <div><div class="card-nome">Bad Bunny</div><div class="card-sub">Latin Trap / Reggaeton</div><div class="card-pais">🇵🇷 Porto Rico</div></div>
            </div>
            <div class="card-data"><i class="bi bi-calendar3 me-1"></i>8 Mai · Palco Secundário</div>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <small style="color:#555"><i class="bi bi-music-note-beamed me-1"></i>1 concerto</small>
              <a href="artista.php?id=11" class="btn-ver">Ver Detalhes</a>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 artista-col" data-genero="afrobeats" data-pais="ng" data-nome="burna boy">
          <div class="lista-card">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="avatar" style="background:#27ae60">BU</div>
              <div><div class="card-nome">Burna Boy</div><div class="card-sub">Afrobeats</div><div class="card-pais">🇳🇬 Nigéria</div></div>
            </div>
            <div class="card-data"><i class="bi bi-calendar3 me-1"></i>7 Mai · Palco Secundário</div>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <small style="color:#555"><i class="bi bi-music-note-beamed me-1"></i>1 concerto</small>
              <a href="artista.php?id=12" class="btn-ver">Ver Detalhes</a>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 artista-col" data-genero="indie rock" data-pais="pt" data-nome="napa">
          <div class="lista-card">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="avatar" style="background:#2980b9">NA</div>
              <div><div class="card-nome">NAPA</div><div class="card-sub">Indie Rock</div><div class="card-pais">🇵🇹 Portugal</div></div>
            </div>
            <div class="card-data"><i class="bi bi-calendar3 me-1"></i>3 Mai · Palco Secundário</div>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <small style="color:#555"><i class="bi bi-music-note-beamed me-1"></i>1 concerto</small>
              <a href="artista.php?id=13" class="btn-ver">Ver Detalhes</a>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 artista-col" data-genero="pop electronic" data-pais="us" data-nome="lady gaga">
          <div class="lista-card">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="avatar" style="background:#9b59b6">LG</div>
              <div><div class="card-nome">Lady Gaga</div><div class="card-sub">Electropop</div><div class="card-pais">🇺🇸 Estados Unidos</div></div>
            </div>
            <div class="card-data"><i class="bi bi-calendar3 me-1"></i>9 Mai · Palco Principal</div>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <small style="color:#555"><i class="bi bi-music-note-beamed me-1"></i>1 concerto</small>
              <a href="artista.php?id=14" class="btn-ver">Ver Detalhes</a>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 artista-col" data-genero="rock metal alternative" data-pais="us" data-nome="linkin park">
          <div class="lista-card">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="avatar" style="background:#7f8c8d">LP</div>
              <div><div class="card-nome">Linkin Park</div><div class="card-sub">Alternative Metal</div><div class="card-pais">🇺🇸 Estados Unidos</div></div>
            </div>
            <div class="card-data"><i class="bi bi-calendar3 me-1"></i>9 Mai · Palco Principal</div>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <small style="color:#555"><i class="bi bi-music-note-beamed me-1"></i>1 concerto</small>
              <a href="artista.php?id=15" class="btn-ver">Ver Detalhes</a>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 artista-col" data-genero="electronic house" data-pais="fr" data-nome="daft punk">
          <div class="lista-card">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="avatar" style="background:#34495e">DP</div>
              <div><div class="card-nome">Daft Punk</div><div class="card-sub">Electronic / House</div><div class="card-pais">🇫🇷 França</div></div>
            </div>
            <div class="card-data"><i class="bi bi-calendar3 me-1"></i>9 Mai · Palco Principal</div>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <small style="color:#555"><i class="bi bi-music-note-beamed me-1"></i>1 concerto</small>
              <a href="artista.php?id=16" class="btn-ver">Ver Detalhes</a>
            </div>
          </div>
        </div>

      </div>
      <div id="semResultados" class="text-center py-5" style="display:none">
        <i class="bi bi-search" style="font-size:2rem;color:#333"></i>
        <p class="mt-2" style="color:#555;font-size:0.9rem">Nenhum artista encontrado.</p>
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
      document.querySelectorAll('.artista-col').forEach(col => {
        const g = col.dataset.genero, p = col.dataset.pais, nm = col.dataset.nome;
        const passaF = filtroActivo==='todos' ||
          (filtroActivo==='pop' && (g.includes('pop')||g.includes('axe'))) ||
          (filtroActivo==='rock' && (g.includes('rock')||g.includes('metal'))) ||
          (filtroActivo==='electronic' && (g.includes('electronic')||g.includes('electro')||g.includes('house'))) ||
          (filtroActivo==='pt' && p==='pt');
        const passaP = !termo || nm.includes(termo) || g.includes(termo);
        col.style.display = (passaF && passaP) ? '' : 'none';
        if (passaF && passaP) n++;
      });
      document.getElementById('countLabel').textContent = n + ' artista' + (n!==1?'s':'');
      document.getElementById('semResultados').style.display = n===0 ? 'block' : 'none';
    }
  </script>
</body>
</html>