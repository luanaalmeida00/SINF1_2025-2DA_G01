<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Artista – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>

<?php
include '../includes/db.php';
include '../includes/bll_artist.php';
include '../includes/header.php';
include '../includes/dal_artist.php';
include '../includes/bll_artist.php';

/* Vai buscar o id do artista que vem no URL */
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$id       = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$artista  = getArtistDetail($pdo, $id);
$concertos = getArtistConcerts($pdo, $id);

if (!$artista) {
    echo '<div class="container" style="padding:3rem 0"><p style="color:#aaa">Artista não encontrado.</p></div>';
    include '../includes/footer.php';
    exit;
}
?>

<section class="hero" style="padding: 50px 0 40px;">
  <div class="container">
    <?= renderArtistDetailHero($artista) ?>
  </div>
</section>

<section>
  <div class="container">
    <h2>Concertos na Queima</h2>
    <?= renderArtistConcertCards($concertos) ?>
  </div>
</section>

<?php include '../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>