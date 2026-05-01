<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registar – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>

<?php include '../includes/header.php'; ?>

<!-- Formulário de registo centrado na página -->
<section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">

        <h2 class="text-center mb-4">Criar Conta</h2>

        <div class="form-card">
          <form action="register.php" method="POST">

            <!-- Nome completo -->
            <div class="mb-3">
              <label class="form-label">Nome completo</label>
              <input type="text" name="name" class="form-control form-dark" placeholder="O teu nome" required>
            </div>

            <!-- Email -->
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control form-dark" placeholder="o_teu@email.com" required>
            </div>

            <!-- Faculdade -->
            <div class="mb-3">
              <label class="form-label">Faculdade</label>
              <select name="faculty_id" class="form-control form-dark">
                <option value="">-- Seleciona a tua faculdade --</option>
                <option value="1">FEUP – Faculdade de Engenharia</option>
                <option value="2">FBAUP – Faculdade de Belas Artes</option>
                <option value="3">FMUP – Faculdade de Medicina</option>
                <option value="4">FDUP – Faculdade de Direito</option>
                <option value="5">FLUP – Faculdade de Letras</option>
                <option value="6">FEP – Faculdade de Economia</option>
                <option value="7">FCUP – Faculdade de Ciências</option>
                <option value="8">ISEP – Instituto Superior de Engenharia</option>
              </select>
            </div>

            <!-- Password -->
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control form-dark" placeholder="••••••••" required>
            </div>

            <!-- Confirmar password -->
            <div class="mb-4">
              <label class="form-label">Confirmar Password</label>
              <input type="password" name="password_confirm" class="form-control form-dark" placeholder="••••••••" required>
            </div>

            <!-- Botão de submissão -->
            <button type="submit" class="btn-roxo w-100">
              <i class="bi bi-person-plus me-2"></i>Criar Conta
            </button>

          </form>

          <!-- Link para login -->
          <p class="text-center mt-3" style="font-size:0.85rem;color:#888;">
            Já tens conta?
            <a href="login.php" style="color:#6a0dad;">Inicia sessão aqui</a>
          </p>

        </div>
      </div>
    </div>
  </div>
</section>

<?php include '../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>