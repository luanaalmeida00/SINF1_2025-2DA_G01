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
      <p class="mt-2">21 eventos em 7 dias — concertos, cerimónias e actividades culturais.</p>
    </div>
  </div>

  <div class="stats-bar">
    <div class="container">
      <div class="row g-3">
        <div class="col-6 col-md-3"><div class="stat-num">21</div><div class="stat-lbl">Eventos</div></div>
        <div class="col-6 col-md-3"><div class="stat-num">12</div><div class="stat-lbl">Concertos</div></div>
        <div class="col-6 col-md-3"><div class="stat-num">6</div><div class="stat-lbl">Cerimónias</div></div>
        <div class="col-6 col-md-3"><div class="stat-num">3</div><div class="stat-lbl">Culturais</div></div>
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
        <span style="font-size:0.8rem;color:#555" id="countLabel">21 eventos</span>
      </div>

      <!-- 3 de Maio -->
      <div class="dia-header dia-sep">
        <div class="dia-header-data">Sábado, 3 de Maio</div>
        <div class="dia-header-info">Dia de abertura · 4 eventos</div>
      </div>
      <div class="d-flex flex-column gap-2 mb-2">
        <div class="evento-col" data-tipo="cultural" data-nome="desfile tunas académicas">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">16h00</div>
            <span class="evento-tipo tipo-cultural">Cultural</span>
            <div class="flex-grow-1">
              <div class="card-nome">Desfile das Tunas Académicas</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Av. dos Aliados, Porto</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i> 4.0</div>
            </div>
            <a href="evento.php?id=1" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
        <div class="evento-col" data-tipo="ceremonia" data-nome="cortejo académico">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">18h00</div>
            <span class="evento-tipo tipo-ceremonia">Cerimónia</span>
            <div class="flex-grow-1">
              <div class="card-nome">Cortejo Académico</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Praça da Liberdade, Porto</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i> 4.2</div>
            </div>
            <a href="evento.php?id=2" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
        <div class="evento-col" data-tipo="ceremonia" data-nome="serenata monumental">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">22h00</div>
            <span class="evento-tipo tipo-ceremonia">Cerimónia</span>
            <div class="flex-grow-1">
              <div class="card-nome">Serenata Monumental</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Praça dos Leões, Porto</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i> 4.5</div>
            </div>
            <a href="evento.php?id=3" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
        <div class="evento-col" data-tipo="concerto" data-nome="concerto abertura mc melody">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">23h30</div>
            <span class="evento-tipo tipo-concerto">Concerto</span>
            <div class="flex-grow-1">
              <div class="card-nome">Concerto de Abertura – MC Melody</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Palco Principal – Parque da Cidade</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i> 4.0</div>
            </div>
            <a href="evento.php?id=4" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
      </div>

      <!-- 4 de Maio -->
      <div class="dia-header dia-sep">
        <div class="dia-header-data">Domingo, 4 de Maio</div>
        <div class="dia-header-info">2 eventos</div>
      </div>
      <div class="d-flex flex-column gap-2 mb-2">
        <div class="evento-col" data-tipo="ceremonia" data-nome="queima do fio">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">15h00</div>
            <span class="evento-tipo tipo-ceremonia">Cerimónia</span>
            <div class="flex-grow-1">
              <div class="card-nome">Queima do Fio</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Reitoria da Universidade do Porto</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i> 4.9</div>
            </div>
            <a href="evento.php?id=5" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
        <div class="evento-col" data-tipo="concerto" data-nome="concerto rosalía">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">22h30</div>
            <span class="evento-tipo tipo-concerto">Concerto</span>
            <div class="flex-grow-1">
              <div class="card-nome">Concerto – Rosalía</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Palco Principal – Parque da Cidade</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i> 4.6</div>
            </div>
            <a href="evento.php?id=6" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
      </div>

      <!-- 5 de Maio -->
      <div class="dia-header dia-sep">
        <div class="dia-header-data">Segunda-feira, 5 de Maio</div>
        <div class="dia-header-info">3 eventos</div>
      </div>
      <div class="d-flex flex-column gap-2 mb-2">
        <div class="evento-col" data-tipo="cultural" data-nome="noite fado académico">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">21h00</div>
            <span class="evento-tipo tipo-cultural">Cultural</span>
            <div class="flex-grow-1">
              <div class="card-nome">Noite de Fado Académico</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Jardim do Palácio de Cristal, Porto</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i> 4.3</div>
            </div>
            <a href="evento.php?id=7" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
        <div class="evento-col" data-tipo="concerto" data-nome="concerto conan osiris">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">22h00</div>
            <span class="evento-tipo tipo-concerto">Concerto</span>
            <div class="flex-grow-1">
              <div class="card-nome">Concerto – Conan Osiris</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Palco Secundário – Parque da Cidade</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i> 4.1</div>
            </div>
            <a href="evento.php?id=8" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
        <div class="evento-col" data-tipo="concerto" data-nome="noite heavy metal metallica">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">23h30</div>
            <span class="evento-tipo tipo-concerto">Concerto</span>
            <div class="flex-grow-1">
              <div class="card-nome">Noite Heavy Metal – Metallica</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Palco Principal – Parque da Cidade</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i> 4.8</div>
            </div>
            <a href="evento.php?id=9" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
      </div>

      <!-- 6 de Maio -->
      <div class="dia-header dia-sep">
        <div class="dia-header-data">Terça-feira, 6 de Maio</div>
        <div class="dia-header-info">3 eventos</div>
      </div>
      <div class="d-flex flex-column gap-2 mb-2">
        <div class="evento-col" data-tipo="cultural" data-nome="prova vinhos académicos">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">18h00</div>
            <span class="evento-tipo tipo-cultural">Cultural</span>
            <div class="flex-grow-1">
              <div class="card-nome">Prova de Vinhos Académicos</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Quinta da Macieirinha, Porto</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i><i class="bi bi-star"></i> 3.8</div>
            </div>
            <a href="evento.php?id=10" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
        <div class="evento-col" data-tipo="concerto" data-nome="concerto carolina deslandes">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">21h30</div>
            <span class="evento-tipo tipo-concerto">Concerto</span>
            <div class="flex-grow-1">
              <div class="card-nome">Concerto – Carolina Deslandes</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Palco Secundário – Parque da Cidade</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i> 4.5</div>
            </div>
            <a href="evento.php?id=11" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
        <div class="evento-col" data-tipo="concerto" data-nome="concerto bruno mars">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">23h00</div>
            <span class="evento-tipo tipo-concerto">Concerto</span>
            <div class="flex-grow-1">
              <div class="card-nome">Concerto – Bruno Mars</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Palco Principal – Parque da Cidade</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i> 4.9</div>
            </div>
            <a href="evento.php?id=12" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
      </div>

      <!-- 7 de Maio -->
      <div class="dia-header dia-sep">
        <div class="dia-header-data">Quarta-feira, 7 de Maio</div>
        <div class="dia-header-info">4 eventos</div>
      </div>
      <div class="d-flex flex-column gap-2 mb-2">
        <div class="evento-col" data-tipo="cultural" data-nome="tarde jazz académico">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">17h00</div>
            <span class="evento-tipo tipo-cultural">Cultural</span>
            <div class="flex-grow-1">
              <div class="card-nome">Tarde de Jazz Académico</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Palco Secundário – Parque da Cidade</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i> 4.0</div>
            </div>
            <a href="evento.php?id=13" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
        <div class="evento-col" data-tipo="concerto" data-nome="concerto burna boy">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">21h00</div>
            <span class="evento-tipo tipo-concerto">Concerto</span>
            <div class="flex-grow-1">
              <div class="card-nome">Concerto – Burna Boy</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Palco Secundário – Parque da Cidade</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i> 4.4</div>
            </div>
            <a href="evento.php?id=14" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
        <div class="evento-col" data-tipo="concerto" data-nome="concerto ivete sangalo">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">22h00</div>
            <span class="evento-tipo tipo-concerto">Concerto</span>
            <div class="flex-grow-1">
              <div class="card-nome">Concerto – Ivete Sangalo</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Palco Secundário – Parque da Cidade</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i> 4.3</div>
            </div>
            <a href="evento.php?id=15" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
        <div class="evento-col" data-tipo="concerto" data-nome="concerto billie eilish">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">23h30</div>
            <span class="evento-tipo tipo-concerto">Concerto</span>
            <div class="flex-grow-1">
              <div class="card-nome">Concerto – Billie Eilish</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Palco Principal – Parque da Cidade</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i> 4.7</div>
            </div>
            <a href="evento.php?id=16" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
      </div>

      <!-- 8 de Maio -->
      <div class="dia-header dia-sep">
        <div class="dia-header-data">Quinta-feira, 8 de Maio</div>
        <div class="dia-header-info">3 eventos</div>
      </div>
      <div class="d-flex flex-column gap-2 mb-2">
        <div class="evento-col" data-tipo="ceremonia" data-nome="grande queimada fogueira">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">21h00</div>
            <span class="evento-tipo tipo-ceremonia">Cerimónia</span>
            <div class="flex-grow-1">
              <div class="card-nome">Grande Queimada</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Parque da Cidade, Porto</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i> 4.9</div>
            </div>
            <a href="evento.php?id=17" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
        <div class="evento-col" data-tipo="concerto" data-nome="concerto bad bunny">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">22h30</div>
            <span class="evento-tipo tipo-concerto">Concerto</span>
            <div class="flex-grow-1">
              <div class="card-nome">Concerto – Bad Bunny</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Palco Secundário – Parque da Cidade</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i> 4.6</div>
            </div>
            <a href="evento.php?id=18" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
        <div class="evento-col" data-tipo="concerto" data-nome="concerto the weeknd">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">23h30</div>
            <span class="evento-tipo tipo-concerto">Concerto</span>
            <div class="flex-grow-1">
              <div class="card-nome">Concerto – The Weeknd</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Palco Principal – Parque da Cidade</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i> 4.8</div>
            </div>
            <a href="evento.php?id=19" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
      </div>

      <!-- 9 de Maio -->
      <div class="dia-header dia-sep">
        <div class="dia-header-data">Sexta-feira, 9 de Maio</div>
        <div class="dia-header-info">Dia de encerramento · 5 eventos</div>
      </div>
      <div class="d-flex flex-column gap-2 mb-2">
        <div class="evento-col" data-tipo="cultural" data-nome="festival gastronomia académica">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">12h00</div>
            <span class="evento-tipo tipo-cultural">Cultural</span>
            <div class="flex-grow-1">
              <div class="card-nome">Festival de Gastronomia Académica</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Recinto do Parque da Cidade</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i> 4.2</div>
            </div>
            <a href="evento.php?id=20" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
        <div class="evento-col" data-tipo="ceremonia" data-nome="cerimónia encerramento despedida">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">19h00</div>
            <span class="evento-tipo tipo-ceremonia">Cerimónia</span>
            <div class="flex-grow-1">
              <div class="card-nome">Cerimónia de Encerramento</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Praça dos Leões, Porto</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i> 4.5</div>
            </div>
            <a href="evento.php?id=21" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
        <div class="evento-col" data-tipo="concerto" data-nome="concerto lady gaga">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">22h00</div>
            <span class="evento-tipo tipo-concerto">Concerto</span>
            <div class="flex-grow-1">
              <div class="card-nome">Concerto – Lady Gaga</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Palco Principal – Parque da Cidade</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i> 4.9</div>
            </div>
            <a href="evento.php?id=22" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
        <div class="evento-col" data-tipo="concerto" data-nome="concerto daft punk eletrónica">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">23h00</div>
            <span class="evento-tipo tipo-concerto">Concerto</span>
            <div class="flex-grow-1">
              <div class="card-nome">Concerto – Daft Punk</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Palco Principal – Parque da Cidade</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i> 5.0</div>
            </div>
            <a href="evento.php?id=23" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
        <div class="evento-col" data-tipo="concerto" data-nome="concerto linkin park encerramento">
          <div class="lista-card lista-card-flex">
            <div class="evento-hora">00h30</div>
            <span class="evento-tipo tipo-concerto">Concerto</span>
            <div class="flex-grow-1">
              <div class="card-nome">Concerto de Encerramento – Linkin Park</div>
              <div class="card-sub"><i class="bi bi-geo-alt me-1"></i>Palco Principal – Parque da Cidade</div>
              <div class="card-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i> 4.7</div>
            </div>
            <a href="evento.php?id=24" class="btn-ver">Ver Detalhes</a>
          </div>
        </div>
      </div>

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
      document.getElementById('countLabel').textContent = n + ' event' + (n!==1?'os':'o');
      document.getElementById('semResultados').style.display = n===0 ? 'block' : 'none';
    }
  </script>
</body>
</html>