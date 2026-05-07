<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Artista – Queima das Fitas 2026</title>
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
      <a href="manage_artists.php" style="color:#6a0dad;text-decoration:none;">
        <i class="bi bi-arrow-left"></i> Gerir Artistas
      </a>
      <h2 style="margin:0;">Editar Artista</h2>
    </div>
 
    <div class="form-card">
      <form action="edit_artist.php" method="POST" enctype="multipart/form-data">
 
        <div class="row g-3">
 
          <!-- Nome -->
          <div class="col-md-8">
            <label class="form-label">Nome do artista</label>
            <!-- value="<?php // echo $artista['name']; ?>" -->
            <input type="text" name="name" class="form-control form-dark" value="Bruno Mars" required>
          </div>
 
          <!-- País -->
          <div class="col-md-4">
            <label class="form-label">País</label>
            <select name="country" class="form-control form-dark" required>
              <option value="">-- Selecionar --</option>
              <option value="PT">🇵🇹 Portugal</option>
              <!-- "selected" vem da BD: <?php // if($artista['country']==='US') echo 'selected'; ?> -->
              <option value="US" selected>🇺🇸 EUA</option>
              <option value="GB">🇬🇧 Reino Unido</option>
              <option value="FR">🇫🇷 França</option>
              <option value="CA">🇨🇦 Canadá</option>
              <option value="DE">🇩🇪 Alemanha</option>
              <option value="ES">🇪🇸 Espanha</option>
              <option value="BR">🇧🇷 Brasil</option>
              <option value="OTHER">🌍 Outro</option>
            </select>
          </div>
 
          <!-- Género musical -->
          <div class="col-md-6">
            <label class="form-label">Género musical</label>
            <!-- value="<?php // echo $artista['genre']; ?>" -->
            <input type="text" name="genre" class="form-control form-dark" value="POP / R&B" required>
          </div>
 
          <!-- Evento associado -->
          <div class="col-md-6">
            <label class="form-label">Evento associado <span style="color:#555">(opcional)</span></label>
            <select name="event_id" class="form-control form-dark">
              <option value="">-- Nenhum --</option>
              <option value="4">Concerto de Abertura – MC Melody</option>
              <!-- "selected" vem da BD -->
              <option value="5" selected>Concerto Bruno Mars</option>
              <option value="6">Noite Heavy Metal – Metallica</option>
              <option value="7">Noite Electrónica – Daft Punk</option>
              <option value="8">Concerto Billie Eilish</option>
              <option value="9">Concerto Lady Gaga</option>
              <option value="10">Concerto Linkin Park</option>
              <option value="11">Concerto NAPA</option>
              <option value="12">Concerto The Weeknd</option>
            </select>
          </div>
 
          <!-- Imagem atual + substituição -->
          <div class="col-md-12">
            <label class="form-label">Imagem <span style="color:#555">(deixa vazio para manter a atual)</span></label>
            <input type="file" name="image" class="form-control form-dark" accept="image/*">
          </div>
 
          <!-- Biografia -->
          <div class="col-12">
            <label class="form-label">Biografia</label>
            <!-- Quando ligares à BD: <?php // echo $artista['biography']; ?> -->
            <textarea name="biography" class="form-control form-dark" rows="5">Bruno Mars, nascido Peter Gene Hernandez, é um cantor e compositor norte-americano conhecido pelos seus êxitos de pop e R&B.</textarea>
          </div>
 
        </div>
 
        <!-- Botões -->
        <div class="d-flex gap-3 mt-4">
          <button type="submit" class="btn-roxo">
            <i class="bi bi-pencil me-2"></i>Guardar Alterações
          </button>
          <a href="manage_artists.php" class="btn-outline-r">Cancelar</a>
        </div>
 
      </form>
    </div>
 
  </div>
</section>
 
<?php include '../../includes/footer.php'; ?>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
 
</body>
</html>