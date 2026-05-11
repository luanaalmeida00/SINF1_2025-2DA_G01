<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>

<?php include '../includes/header.php'; ?>

<!-- Formulário de login centrado na página -->
<section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5 col-lg-4">

        <h2 class="text-center mb-4">Login</h2>

        <div class="form-card">
          <form action="login.php" method="POST">

            <!-- Campo de email -->
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control form-dark" placeholder="o_teu@email.com" required>
            </div>

            <!-- Campo de password -->
            <div class="mb-4">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control form-dark" placeholder="••••••••" required>
            </div>

            <!-- Botão de submissão -->
            <button type="submit" class="btn-roxo w-100">
              <i class="bi bi-box-arrow-in-right me-2"></i>Entrar
            </button>

          </form>

          <!-- Link para registo -->
          <p class="text-center mt-3" style="font-size:0.85rem;color:#888;">
            Ainda não tens conta?
            <a href="register.php" style="color:#6a0dad;">Regista-te aqui</a>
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