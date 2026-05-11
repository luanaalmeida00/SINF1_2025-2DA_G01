<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Evento – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../../css/style.css" rel="stylesheet">
</head>
<body>

<?php include '../../includes/header.php'; ?>

<section>
  <div class="container">

    <!-- Título da página -->
    <div class="d-flex align-items-center gap-3 mb-4">
      <a href="dashboard.php" style="color:#6a0dad;text-decoration:none;">
        <i class="bi bi-arrow-left"></i> Dashboard
      </a>
      <h2 style="margin:0;">Editar Evento</h2>
    </div>

    <div class="form-card">
      <form action="edit_event.php" method="POST" enctype="multipart/form-data">

        <div class="row g-3">

          <!-- Nome do evento -->
          <div class="col-md-8">
            <label class="form-label">Nome do evento</label>
            <!-- Quando ligares à BD, o value fica: value="<?php // echo $evento['name']; ?>" -->
            <input type="text" name="name" class="form-control form-dark" value="Noite POP – Sabrina Carpenter e Bruno Mars" required>
          </div>

          <!-- Tipo de evento -->
          <div class="col-md-4">
            <label class="form-label">Tipo</label>
            <select name="event_type_id" class="form-control form-dark" required>
              <option value="">-- Selecionar --</option>
              <!-- Quando ligares à BD, adds "selected" na opção certa -->
              <option value="1">Cerimónia Académica</option>
              <option value="2" selected>Concerto</option>
              <option value="3">Atividade Cultural</option>
            </select>
          </div>

          <!-- Data e hora -->
          <div class="col-md-6">
            <label class="form-label">Data e hora</label>
            <input type="datetime-local" name="date_time" class="form-control form-dark" value="2026-05-06T22:30" required>
          </div>

          <!-- Localização -->
          <div class="col-md-6">
            <label class="form-label">Localização</label>
            <input type="text" name="location" class="form-control form-dark" value="Palco Principal – Parque da Cidade" required>
          </div>

          <!-- Barraca associada (opcional) -->
          <div class="col-md-6">
            <label class="form-label">Barraca associada <span style="color:#555">(opcional)</span></label>
            <select name="tent_id" class="form-control form-dark">
              <option value="" selected>-- Nenhuma --</option>
              <option value="1">Barraca da FEUP</option>
              <option value="2">Barraca da FBAUP</option>
              <option value="3">Barraca da FMUP</option>
              <option value="4">Barraca da FDUP</option>
              <option value="5">Barraca da FLUP</option>
              <option value="6">Barraca da FEP</option>
              <option value="7">Barraca da FCUP</option>
              <option value="8">Barraca do ISEP</option>
            </select>
          </div>

          <!-- Imagem atual + opção de substituir -->
          <div class="col-md-6">
            <label class="form-label">Imagem <span style="color:#555">(deixa vazio para manter a atual)</span></label>
            <input type="file" name="image" class="form-control form-dark" accept="image/*">
          </div>

          <!-- Descrição -->
          <div class="col-12">
            <label class="form-label">Descrição</label>
            <textarea name="description" class="form-control form-dark" rows="4">Duplo concerto com Sabrina Carpenter e Bruno Mars.</textarea>
          </div>

        </div>

        <!-- Botões -->
        <div class="d-flex gap-3 mt-4">
          <button type="submit" class="btn-roxo">
            <i class="bi bi-pencil me-2"></i>Guardar Alterações
          </button>
          <a href="dashboard.php" class="btn-outline-r">Cancelar</a>
        </div>

      </form>
    </div>

  </div>
</section>

<?php include '../../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>