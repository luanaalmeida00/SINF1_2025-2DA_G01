<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Barraca – Queima das Fitas 2026</title>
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
      <h2 style="margin:0;">Editar Barraca</h2>
    </div>

    <div class="form-card">
      <form action="edit_tent.php" method="POST" enctype="multipart/form-data">

        <div class="row g-3">

          <!-- Nome da barraca -->
          <div class="col-md-8">
            <label class="form-label">Nome da barraca</label>
            <!-- Quando ligares à BD: value="<?php // echo $barraca['name']; ?>" -->
            <input type="text" name="name" class="form-control form-dark" value="Barraca da FEUP" required>
          </div>

          <!-- Faculdade associada -->
          <div class="col-md-4">
            <label class="form-label">Faculdade associada</label>
            <select name="faculty_id" class="form-control form-dark" required>
              <option value="">-- Selecionar --</option>
              <!-- Quando ligares à BD, adiciona "selected" na opção certa -->
              <option value="1" selected>FEUP – Faculdade de Engenharia</option>
              <option value="2">FBAUP – Faculdade de Belas Artes</option>
              <option value="3">FMUP – Faculdade de Medicina</option>
              <option value="4">FDUP – Faculdade de Direito</option>
              <option value="5">FLUP – Faculdade de Letras</option>
              <option value="6">FEP – Faculdade de Economia</option>
              <option value="7">FCUP – Faculdade de Ciências</option>
              <option value="8">ICBAS – Instituto Biomédico Abel Salazar</option>
            </select>
          </div>

          <!-- Localização no recinto -->
          <div class="col-md-6">
            <label class="form-label">Localização no recinto</label>
            <input type="text" name="location" class="form-control form-dark" value="Zona Norte – Parque da Cidade" required>
          </div>

          <!-- Cor representativa -->
          <div class="col-md-6">
            <label class="form-label">Cor representativa <span style="color:#555">(opcional)</span></label>
            <input type="color" name="color" class="form-control form-dark" value="#0055A5"
              style="height:38px;padding:2px 4px;cursor:pointer;">
          </div>

          <!-- Hora de abertura -->
          <div class="col-md-6">
            <label class="form-label">Hora de abertura</label>
            <input type="time" name="opening_time" class="form-control form-dark" value="20:00" required>
          </div>

          <!-- Hora de encerramento -->
          <div class="col-md-6">
            <label class="form-label">Hora de encerramento</label>
            <input type="time" name="closing_time" class="form-control form-dark" value="04:00" required>
          </div>

          <!-- Imagem -->
          <div class="col-md-6">
            <label class="form-label">Imagem <span style="color:#555">(deixa vazio para manter a atual)</span></label>
            <input type="file" name="image" class="form-control form-dark" accept="image/*">
          </div>

          <!-- Descrição -->
          <div class="col-12">
            <label class="form-label">Descrição</label>
            <textarea name="description" class="form-control form-dark" rows="4">A barraca da FEUP é um dos pontos de encontro mais animados da Queima das Fitas, com música ao vivo, petiscos e uma grande variedade de bebidas.</textarea>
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