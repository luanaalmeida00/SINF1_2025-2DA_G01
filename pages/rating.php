<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detalhe de Avaliação – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>
 
<?php include '../includes/header.php'; ?>
 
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
 
  <!-- Page header -->
  <div class="dash-welcome">
    <div>
      <h1 class="dash-title"><i class="bi bi-star-fill me-2" style="color:#E9C46A"></i>Detalhe da Avaliação</h1>
      <p class="dash-subtitle">Informação completa sobre a avaliação e comentário associado.</p>
    </div>
    <button class="btn-danger" onclick="confirmDelete()">
      <i class="bi bi-trash me-2"></i>Eliminar Avaliação
    </button>
  </div>
 
  <div class="row justify-content-center">
    <div class="col-lg-7">
 
      <div class="rating-detail-card mb-3">
 
        <!-- User + score -->
        <div class="rating-detail-header">
          <div class="rating-detail-avatar">JF</div>
          <div class="flex-grow-1">
            <div class="rating-detail-user">João Ferreira</div>
            <div class="rating-detail-email">joao.ferreira@fl.up.pt</div>
          </div>
          <div class="text-end">
            <div class="rating-big-stars">
              <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
            </div>
            <div class="rating-big-num">5 / 5</div>
          </div>
        </div>
 
        <!-- Meta -->
        <div class="rating-detail-meta">
          <div class="rating-meta-row">
            <span class="rating-meta-label"><i class="bi bi-tag me-1"></i>Tipo</span>
            <span class="tbl-tag">Evento</span>
          </div>
          <div class="rating-meta-row">
            <span class="rating-meta-label"><i class="bi bi-calendar-event me-1"></i>Avaliado</span>
            <a href="evento.php?id=6" class="rating-meta-link">Noite Heavy Metal – Metallica</a>
          </div>
          <div class="rating-meta-row">
            <span class="rating-meta-label"><i class="bi bi-clock me-1"></i>Data</span>
            <span class="rating-meta-val">3 de Maio de 2026 · 23h47</span>
          </div>
        </div>
 
        <!-- Comment -->
        <div class="rating-comment-wrap">
          <div class="rating-panel-title"><i class="bi bi-chat-left-text me-2" style="color:#6a0dad"></i>Comentário</div>
          <div class="rating-comment-body">
            "Um concerto absolutamente incrível! A Metallica esteve ao melhor nível, o som estava perfeito e a energia da multidão era contagiante. Definitivamente o ponto alto da Queima deste ano. Voltava mil vezes sem pensar duas vezes."
          </div>
        </div>
 
      </div>
 
      <!-- Navigation -->
      <div class="rating-nav">
        <a href="rating.php?id=7" class="rating-nav-btn"><i class="bi bi-chevron-left me-1"></i>Anterior</a>
        <span class="rating-nav-pos">8 de 284</span>
        <a href="rating.php?id=9" class="rating-nav-btn">Próxima <i class="bi bi-chevron-right ms-1"></i></a>
      </div>
 
    </div>
  </div>
 
</div>
 
<!-- Delete modal -->
<div class="modal-overlay" id="deleteModal">
  <div class="modal-box">
    <div class="modal-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
    <h3>Eliminar Avaliação</h3>
    <p>Tens a certeza que queres eliminar a avaliação de <strong>João Ferreira</strong>? Esta ação não pode ser desfeita.</p>
    <div class="modal-actions">
      <button class="btn-outline-r" onclick="closeModal()">Cancelar</button>
      <button class="btn-danger" onclick="window.location='manage_ratings.php'">Eliminar</button>
    </div>
  </div>
</div>
 
<?php include '../includes/footer.php'; ?>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function confirmDelete() {
  document.getElementById('deleteModal').classList.add('active');
}
function closeModal() {
  document.getElementById('deleteModal').classList.remove('active');
}
</script>
</body>
</html>