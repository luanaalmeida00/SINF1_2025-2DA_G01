<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>
 
<?php include '../../includes/header.php'; ?>
 
<!-- Breadcrumb -->
<div class="admin-breadcrumb">
  <div class="container">
    <span><i class="bi bi-shield-lock me-1"></i>Painel de Administração</span>
    <span class="admin-badge">Admin</span>
  </div>
</div>
 
<div class="container" style="padding: 2.5rem 0 4rem;">
 
  <!-- Welcome header -->
  <div class="dash-welcome">
    <div>
      <h1 class="dash-title">Olá, Administrador <span>👋</span></h1>
      <p class="dash-subtitle">Bem-vindo ao painel de controlo da Queima das Fitas 2026. Gere todos os conteúdos do festival a partir daqui.</p>
    </div>
    <div class="dash-date">
      <i class="bi bi-calendar3 me-1"></i>
      <?php echo date('d \d\e F \d\e Y'); ?>
    </div>
  </div>
 
  <!-- Stats row -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(106,13,173,0.15);color:#6a0dad"><i class="bi bi-calendar-event"></i></div>
        <div class="stat-value">21</div>
        <div class="stat-label">Eventos</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(230,57,70,0.12);color:#E63946"><i class="bi bi-music-note-beamed"></i></div>
        <div class="stat-value">16</div>
        <div class="stat-label">Artistas</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(42,157,143,0.12);color:#2A9D8F"><i class="bi bi-people"></i></div>
        <div class="stat-value">8</div>
        <div class="stat-label">Faculdades</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(233,196,106,0.12);color:#E9C46A"><i class="bi bi-person-check"></i></div>
        <div class="stat-value">342</div>
        <div class="stat-label">Utilizadores</div>
      </div>
    </div>
  </div>
 
  <!-- Main management panels -->
  <h2 class="dash-section-title">Gestão de Conteúdos</h2>
  <div class="row g-4 mb-5">
 
    <!-- Manage Events -->
    <div class="col-md-4">
      <div class="manage-card">
        <div class="manage-card-header" style="border-color:#6a0dad">
          <div class="manage-icon" style="background:#6a0dad"><i class="bi bi-calendar-event"></i></div>
          <div>
            <div class="manage-card-title">Eventos</div>
            <div class="manage-card-count">21 eventos registados</div>
          </div>
        </div>
        <p class="manage-card-desc">Cria, edita e remove eventos do festival. Gere cerimónias académicas, concertos e atividades culturais.</p>
        <div class="manage-actions">
          <a href="http://localhost/SINF/SINF1_queima_das_fitas/pages/admin/manage_events.php" class="btn-roxo w-100 text-center mb-2"><i class="bi bi-grid me-2"></i>Gerir Eventos</a>
          <a href="manage_events.php?action=create" class="btn-outline-r w-100 text-center" style="font-size:0.82rem"><i class="bi bi-plus-lg me-1"></i>Novo Evento</a>
        </div>
        <div class="manage-quick-links">
          <span class="quick-link-label">Filtrar por:</span>
          <a href="manage_events.php?type=concerto" class="quick-link">Concertos</a>
          <a href="manage_events.php?type=ceremonia" class="quick-link">Cerimónias</a>
          <a href="manage_events.php?type=cultural" class="quick-link">Cultural</a>
        </div>
      </div>
    </div>
 
    <!-- Manage Artists -->
    <div class="col-md-4">
      <div class="manage-card">
        <div class="manage-card-header" style="border-color:#E63946">
          <div class="manage-icon" style="background:#E63946"><i class="bi bi-music-note-list"></i></div>
          <div>
            <div class="manage-card-title">Artistas</div>
            <div class="manage-card-count">16 artistas registados</div>
          </div>
        </div>
        <p class="manage-card-desc">Gere os artistas que actuam no festival. Associa artistas a eventos de concerto e edita as suas biografias.</p>
        <div class="manage-actions">
          <a href="http://localhost/SINF/SINF1_queima_das_fitas/pages/admin/manage_artists.php" class="btn-roxo w-100 text-center mb-2"><i class="bi bi-grid me-2"></i>Gerir Artistas</a>
          <a href="http://localhost/SINF/SINF1_queima_das_fitas/pages/admin/new_artist.php" class="btn-outline-r w-100 text-center" style="font-size:0.82rem"><i class="bi bi-plus-lg me-1"></i>Novo Artista</a>
        </div>
        <div class="manage-quick-links">
          <span class="quick-link-label">Filtrar por:</span>
          <a href="manage_artists.php?country=US" class="quick-link">🇺🇸 EUA</a>
          <a href="manage_artists.php?country=PT" class="quick-link">🇵🇹 Portugal</a>
          <a href="manage_artists.php?country=FR" class="quick-link">🇫🇷 França</a>
        </div>
      </div>
    </div>
 
    <!-- Manage Tents -->
    <div class="col-md-4">
      <div class="manage-card">
        <div class="manage-card-header" style="border-color:#2A9D8F">
          <div class="manage-icon" style="background:#2A9D8F"><i class="bi bi-house-door"></i></div>
          <div>
            <div class="manage-card-title">Barracas</div>
            <div class="manage-card-count">8 barracas registadas</div>
          </div>
        </div>
        <p class="manage-card-desc">Gere as barracas das faculdades, os seus horários, localizações e informações associadas a cada faculdade.</p>
        <div class="manage-actions">
          <a href="http://localhost/SINF/SINF1_queima_das_fitas/pages/admin/manage_tents.php" class="btn-roxo w-100 text-center mb-2"><i class="bi bi-grid me-2"></i>Gerir Barracas</a>
          <a href="manage_tents.php?action=create" class="btn-outline-r w-100 text-center" style="font-size:0.82rem"><i class="bi bi-plus-lg me-1"></i>Nova Barraca</a>
        </div>
        <div class="manage-quick-links">
          <span class="quick-link-label">Ver:</span>
          <a href="manage_tents.php?open=now" class="quick-link">Abertas agora</a>
          <a href="barracas.php" class="quick-link">Vista pública</a>
        </div>
      </div>
    </div>
  </div>
 
  <!-- Secondary management -->
  <h2 class="dash-section-title">Gestão de Utilizadores & Sistema</h2>
  <div class="row g-3 mb-5">
 
    <div class="col-md-4 col-6">
      <a href="manage_users.php" class="sys-card">
        <div class="sys-card-icon" style="color:#6a0dad"><i class="bi bi-people-fill"></i></div>
        <div class="sys-card-label">Utilizadores</div>
        <div class="sys-card-sub">342 registados</div>
      </a>
    </div>
    <div class="col-md-4 col-6">
      <a href="manage_faculties.php" class="sys-card">
        <div class="sys-card-icon" style="color:#2A9D8F"><i class="bi bi-building"></i></div>
        <div class="sys-card-label">Faculdades</div>
        <div class="sys-card-sub">8 faculdades</div>
      </a>
    </div>
    <div class="col-md-4 col-6">
      <a href="manage_ratings.php" class="sys-card">
        <div class="sys-card-icon" style="color:#E9C46A"><i class="bi bi-star-half"></i></div>
        <div class="sys-card-label">Avaliações</div>
        <div class="sys-card-sub">Ver todas</div>
      </a>
    </div>
  </div>
 
  <!-- Recent activity + Alerts side by side -->
  <div class="row g-4">
 
    <!-- Recent ratings -->
    <div class="col-md-6">
      <div class="dash-panel">
        <div class="dash-panel-header">
          <h3><i class="bi bi-star-fill me-2" style="color:#6a0dad"></i>Avaliações Recentes</h3>
          <a href="manage_ratings.php" class="ver-todos">Ver todas <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="rating-list">
          <div class="rating-row">
            <div class="rating-user">JS</div>
            <div class="rating-info">
              <div class="rating-event">Noite Heavy Metal – Metallica</div>
              <div class="rating-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i> <span>5.0</span></div>
            </div>
            <div class="rating-time">há 12m</div>
          </div>
          <div class="rating-row">
            <div class="rating-user">AM</div>
            <div class="rating-info">
              <div class="rating-event">Barraca FEUP</div>
              <div class="rating-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i> <span>4.0</span></div>
            </div>
            <div class="rating-time">há 34m</div>
          </div>
          <div class="rating-row">
            <div class="rating-user">RP</div>
            <div class="rating-info">
              <div class="rating-event">Serenata Monumental</div>
              <div class="rating-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i> <span>4.5</span></div>
            </div>
            <div class="rating-time">há 1h</div>
          </div>
          <div class="rating-row">
            <div class="rating-user">CL</div>
            <div class="rating-info">
              <div class="rating-event">Concerto de Abertura – MC Melody</div>
              <div class="rating-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i><i class="bi bi-star"></i> <span>3.0</span></div>
            </div>
            <div class="rating-time">há 2h</div>
          </div>
        </div>
      </div>
    </div>
 
    <!-- Upcoming events alerts -->
    <div class="col-md-6">
      <div class="dash-panel">
        <div class="dash-panel-header">
          <h3><i class="bi bi-bell-fill me-2" style="color:#E9C46A"></i>Alertas – Próximas 48h</h3>
          <a href="manage_events.php" class="ver-todos">Ver eventos <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="alert-list">
          <div class="alert-row">
            <div class="alert-dot" style="background:#6a0dad"></div>
            <div class="alert-info">
              <div class="alert-name">Serenata Monumental</div>
              <div class="alert-meta"><i class="bi bi-clock me-1"></i>3 Mai · 22h00 &nbsp;·&nbsp; <i class="bi bi-geo-alt me-1"></i>Praça dos Leões</div>
            </div>
            <span class="alert-badge">Hoje</span>
          </div>
          <div class="alert-row">
            <div class="alert-dot" style="background:#E63946"></div>
            <div class="alert-info">
              <div class="alert-name">Concerto de Abertura – MC Melody</div>
              <div class="alert-meta"><i class="bi bi-clock me-1"></i>3 Mai · 23h30 &nbsp;·&nbsp; <i class="bi bi-geo-alt me-1"></i>Parque da Cidade</div>
            </div>
            <span class="alert-badge">Hoje</span>
          </div>
          <div class="alert-row">
            <div class="alert-dot" style="background:#2A9D8F"></div>
            <div class="alert-info">
              <div class="alert-name">Cortejo Académico</div>
              <div class="alert-meta"><i class="bi bi-clock me-1"></i>4 Mai · 15h00 &nbsp;·&nbsp; <i class="bi bi-geo-alt me-1"></i>Reitoria UP</div>
            </div>
            <span class="alert-badge alert-badge-soon">Amanhã</span>
          </div>
          <div class="alert-row">
            <div class="alert-dot" style="background:#F4A261"></div>
            <div class="alert-info">
              <div class="alert-name">Concerto Bruno Mars</div>
              <div class="alert-meta"><i class="bi bi-clock me-1"></i>4 Mai · 23h30 &nbsp;·&nbsp; <i class="bi bi-geo-alt me-1"></i>Parque da Cidade</div>
            </div>
            <span class="alert-badge alert-badge-soon">Amanhã</span>
          </div>
        </div>
      </div>
    </div>
 
  </div>
</div>
 
<?php include '../../includes/footer.php'; ?>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>