
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Queima das Fitas do Porto 2026</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
<!-- Incluir o cabeçalho a partir do ficheiro separado -->
<?php include 'includes/header.php'; ?>
  <!-- Secção principal (hero) com o título do festival, botões e imagem -->
  <section class="hero">
    <div class="container">
      <div class="row align-items-center">
        <!-- Coluna da esquerda: texto, botões e estatísticas -->
        <div class="col-lg-7" style="width: 50.33333333%;">
          <p style="color:#6a0dad;font-size:0.8rem;text-transform:uppercase;letter-spacing:0.15em">Porto · 3 a 9 de Maio de 2026</p>
          <h1>QUEIMA DAS<br><span>FITAS</span> 2026</h1>
          <p class="mt-3 mb-4">O maior festival académico do norte de Portugal.<br>7 dias de cerimónias, concertos e atividades culturais.</p>
          <!-- Botões de ação principal -->
          <div class="d-flex gap-3 flex-wrap">
            <a href="eventos.php" class="btn-roxo"><i class="bi bi-calendar3 me-2"></i>Ver Programa</a>
            <a href="register.php" class="btn-outline-r"><i class="bi bi-person-plus me-2"></i>Registar</a>
          </div>
          <!-- Estatísticas rápidas do festival -->
          <div class="d-flex gap-4 mt-4 flex-wrap">
            <div><span style="font-size:1.5rem;font-weight:bold;color:#6a0dad">21</span><br><small style="color:#666;font-size:0.72rem">EVENTOS</small></div>
            <div><span style="font-size:1.5rem;font-weight:bold;color:#6a0dad">16</span><br><small style="color:#666;font-size:0.72rem">ARTISTAS</small></div>
            <div><span style="font-size:1.5rem;font-weight:bold;color:#6a0dad">8</span><br><small style="color:#666;font-size:0.72rem">FACULDADES</small></div>
            <div><span style="font-size:1.5rem;font-weight:bold;color:#6a0dad">7</span><br><small style="color:#666;font-size:0.72rem">DIAS</small></div>
          </div>
        </div>
        <!-- Coluna da direita: imagem do festival (escondida no telemóvel) -->
        <div class="col-lg-5 d-none d-lg-block">
          <img src="images/queima.jpg" alt="Queima das Fitas" style="width:120%;border-radius:8px;object-fit:cover;max-height:380px;">
        </div>
      </div>
    </div>
  </section>

  <!-- Conta decrescente para o início do festival -->
  <div class="countdown">
    <small>Contagem decrescente para o início da queima</small>
    <div class="d-flex justify-content-center align-items-center mt-2 flex-wrap">
      <div><div class="cd-num" id="cd-dias">00</div><div class="cd-lbl">Dias</div></div>
      <span class="cd-sep">:</span>
      <div><div class="cd-num" id="cd-horas">00</div><div class="cd-lbl">Horas</div></div>
      <span class="cd-sep">:</span>
      <div><div class="cd-num" id="cd-minutos">00</div><div class="cd-lbl">Min</div></div>
      <span class="cd-sep">:</span>
      <div><div class="cd-num" id="cd-segundos">00</div><div class="cd-lbl">Seg</div></div>
    </div>
  </div>

  <!-- Listagem dos próximos eventos com data, local e avaliação -->
  <section>
    <div class="container">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Próximos Eventos</h2>
        <a href="eventos.php" class="ver-todos">Ver todos <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="row g-3">
        <!-- Evento 1: Serenata Monumental -->
        <div class="col-md-4">
          <a href="evento.php?id=1" class="evento-card">
            <span class="evento-tipo tipo-ceremonia">Cerimónia</span>
            <div class="evento-data"><i class="bi bi-calendar3 me-1"></i>3 Mai · 22h00</div>
            <div class="evento-nome">Serenata Monumental</div>
            <div class="evento-local"><i class="bi bi-geo-alt me-1"></i>Praça dos Leões, Porto</div>
            <div class="evento-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i> 4.5</div>
          </a>
        </div>
        <!-- Evento 2: Concerto de Abertura -->
        <div class="col-md-4">
          <a href="evento.php?id=4" class="evento-card">
            <span class="evento-tipo tipo-concerto">Concerto</span>
            <div class="evento-data"><i class="bi bi-calendar3 me-1"></i>3 Mai · 23h30</div>
            <div class="evento-nome">Concerto de Abertura – MC Melody</div>
            <div class="evento-local"><i class="bi bi-geo-alt me-1"></i>Palco Principal – Parque da Cidade</div>
            <div class="evento-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i> 4.0</div>
          </a>
        </div>
        <!-- Evento 3: Noite Heavy Metal -->
        <div class="col-md-4">
          <a href="evento.php?id=6" class="evento-card">
            <span class="evento-tipo tipo-concerto">Concerto</span>
            <div class="evento-data"><i class="bi bi-calendar3 me-1"></i>5 Mai · 23h30</div>
            <div class="evento-nome">Noite Heavy Metal – Metallica</div>
            <div class="evento-local"><i class="bi bi-geo-alt me-1"></i>Palco Principal – Parque da Cidade</div>
            <div class="evento-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i> 4.8</div>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Artistas em destaque no festival -->
  <section style="background:#161616;border-top:1px solid #222;border-bottom:1px solid #222">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Artistas em Destaque</h2>
        <a href="artistas.php" class="ver-todos">Ver todos <i class="bi bi-arrow-right"></i></a>
      </div>
      <!-- Grelha de artistas com sigla, nome, género e bandeira do país -->
      <div class="row g-2">
        <div class="col-6 col-md-3"><a href="artista.php?id=6"  class="artista-item"><div class="artista-sigla">BM</div><div><div class="artista-nome">Bruno Mars</div><div class="artista-genero">POP / R&amp;B</div></div><span class="artista-flag">🇺🇸</span></a></div>
        <div class="col-6 col-md-3"><a href="artista.php?id=10" class="artista-item"><div class="artista-sigla">TW</div><div><div class="artista-nome">The Weeknd</div><div class="artista-genero">Alternative R&amp;B</div></div><span class="artista-flag">🇨🇦</span></a></div>
        <div class="col-6 col-md-3"><a href="artista.php?id=14" class="artista-item"><div class="artista-sigla">LG</div><div><div class="artista-nome">Lady Gaga</div><div class="artista-genero">Electropop</div></div><span class="artista-flag">🇺🇸</span></a></div>
        <div class="col-6 col-md-3"><a href="artista.php?id=3"  class="artista-item"><div class="artista-sigla">MT</div><div><div class="artista-nome">Metallica</div><div class="artista-genero">Heavy Metal</div></div><span class="artista-flag">🇺🇸</span></a></div>
        <div class="col-6 col-md-3"><a href="artista.php?id=7"  class="artista-item"><div class="artista-sigla">BE</div><div><div class="artista-nome">Billie Eilish</div><div class="artista-genero">Alternative POP</div></div><span class="artista-flag">🇺🇸</span></a></div>
        <div class="col-6 col-md-3"><a href="artista.php?id=16" class="artista-item"><div class="artista-sigla">DP</div><div><div class="artista-nome">Daft Punk</div><div class="artista-genero">Electronic</div></div><span class="artista-flag">🇫🇷</span></a></div>
        <div class="col-6 col-md-3"><a href="artista.php?id=15" class="artista-item"><div class="artista-sigla">LP</div><div><div class="artista-nome">Linkin Park</div><div class="artista-genero">Alternative Metal</div></div><span class="artista-flag">🇺🇸</span></a></div>
        <div class="col-6 col-md-3"><a href="artista.php?id=13" class="artista-item"><div class="artista-sigla">NA</div><div><div class="artista-nome">NAPA</div><div class="artista-genero">Indie Rock</div></div><span class="artista-flag">🇵🇹</span></a></div>
      </div>
    </div>
  </section>

  <!-- Barracas das faculdades com horários e cores identificativas -->
  <section>
    <div class="container">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Barracas das Faculdades</h2>
        <a href="barracas.php" class="ver-todos">Ver todas <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="row g-3">
        <div class="col-6 col-md-3"><a href="barraca.php?id=1" class="barraca-card"><div class="barraca-topo" style="background:#0055A5">FEUP</div><div class="barraca-info"><div class="barraca-fac">Faculdade de Engenharia</div><div class="barraca-hora"><i class="bi bi-clock me-1"></i>20h – 4h</div></div></a></div>
        <div class="col-6 col-md-3"><a href="barraca.php?id=2" class="barraca-card"><div class="barraca-topo" style="background:#E63946">FBAUP</div><div class="barraca-info"><div class="barraca-fac">Faculdade de Belas Artes</div><div class="barraca-hora"><i class="bi bi-clock me-1"></i>19h – 3h</div></div></a></div>
        <div class="col-6 col-md-3"><a href="barraca.php?id=3" class="barraca-card"><div class="barraca-topo" style="background:#2A9D8F">FMUP</div><div class="barraca-info"><div class="barraca-fac">Faculdade de Medicina</div><div class="barraca-hora"><i class="bi bi-clock me-1"></i>21h – 4h</div></div></a></div>
        <div class="col-6 col-md-3"><a href="barraca.php?id=4" class="barraca-card"><div class="barraca-topo" style="background:#E9C46A;color:#111">FDUP</div><div class="barraca-info"><div class="barraca-fac">Faculdade de Direito</div><div class="barraca-hora"><i class="bi bi-clock me-1"></i>20h – 3h30</div></div></a></div>
        <div class="col-6 col-md-3"><a href="barraca.php?id=5" class="barraca-card"><div class="barraca-topo" style="background:#8338EC">FLUP</div><div class="barraca-info"><div class="barraca-fac">Faculdade de Letras</div><div class="barraca-hora"><i class="bi bi-clock me-1"></i>19h30 – 3h</div></div></a></div>
        <div class="col-6 col-md-3"><a href="barraca.php?id=6" class="barraca-card"><div class="barraca-topo" style="background:#F4A261;color:#111">FEP</div><div class="barraca-info"><div class="barraca-fac">Faculdade de Economia</div><div class="barraca-hora"><i class="bi bi-clock me-1"></i>20h – 4h</div></div></a></div>
        <div class="col-6 col-md-3"><a href="barraca.php?id=7" class="barraca-card"><div class="barraca-topo" style="background:#457B9D">FCUP</div><div class="barraca-info"><div class="barraca-fac">Faculdade de Ciências</div><div class="barraca-hora"><i class="bi bi-clock me-1"></i>20h30 – 3h30</div></div></a></div>
        <div class="col-6 col-md-3"><a href="barraca.php?id=8" class="barraca-card"><div class="barraca-topo" style="background:#06A77D">ICBAS</div><div class="barraca-info"><div class="barraca-fac">Instituto Biomédico</div><div class="barraca-hora"><i class="bi bi-clock me-1"></i>21h – 4h</div></div></a></div>
      </div>
    </div>
  </section>

  <!-- Chamada à acção para o utilizador criar conta e gerir a sua agenda -->
  <div class="cta">
    <div class="container">
      <h2>Cria a tua <span>Agenda Pessoal</span></h2>
      <p>Regista-te para guardar eventos, receber alertas e avaliar concertos.</p>
      <div class="d-flex justify-content-center gap-3 flex-wrap">
        <a href="register.php" class="btn-roxo"><i class="bi bi-person-plus me-2"></i>Criar Conta</a>
        <a href="eventos.php"  class="btn-outline-r">Ver Programa <i class="bi bi-calendar3 ms-2"></i></a>
      </div>
    </div>
  </div>
  <!-- Incluir o rodapé a partir do ficheiro separado -->
  <?php include 'includes/footer.php'; ?>

  <!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/countdown.js"></script>

</body>
</html>