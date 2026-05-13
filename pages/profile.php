<?php
session_start();
require_once '../includes/db.php';

// Simulação de sessão — troca por autenticação real quando tiveres
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 2; // Ana Silva para teste
}
$uid = $_SESSION['user_id'];

// ── Guardar perfil ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'perfil') {
    $stmt = $pdo->prepare("UPDATE user SET name=?, email=?, bio=?, faculty_id=? WHERE id=?");
    $stmt->execute([
        trim($_POST['nome'] . ' ' . $_POST['apelido']),
        trim($_POST['email']),
        trim($_POST['bio']),
        $_POST['faculty_id'] ?: null,
        $uid
    ]);
    $msgPerfil = 'Perfil actualizado com sucesso.';
}

// ── Alterar password ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'password') {
    $user = $pdo->prepare("SELECT password FROM user WHERE id=?");
    $user->execute([$uid]);
    $hash = $user->fetchColumn();

    if (!password_verify($_POST['pw_atual'], $hash)) {
        $msgPw = ['erro', 'Palavra-passe actual incorrecta.'];
    } elseif (strlen($_POST['pw_nova']) < 8) {
        $msgPw = ['erro', 'A nova palavra-passe deve ter pelo menos 8 caracteres.'];
    } elseif ($_POST['pw_nova'] !== $_POST['pw_conf']) {
        $msgPw = ['erro', 'As palavras-passe não coincidem.'];
    } else {
        $stmt = $pdo->prepare("UPDATE user SET password=? WHERE id=?");
        $stmt->execute([password_hash($_POST['pw_nova'], PASSWORD_DEFAULT), $uid]);
        $msgPw = ['ok', 'Palavra-passe actualizada com sucesso.'];
    }
}

// ── Remover da agenda ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'remover_agenda') {
    $stmt = $pdo->prepare("DELETE FROM personal_agenda WHERE user_id=? AND event_id=?");
    $stmt->execute([$uid, $_POST['event_id']]);
    header('Location: perfil.php?tab=agenda');
    exit;
}

// ── Apagar avaliação de evento ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'apagar_av_evento') {
    $stmt = $pdo->prepare("DELETE FROM rating_events WHERE user_id=? AND event_id=?");
    $stmt->execute([$uid, $_POST['event_id']]);
    header('Location: perfil.php?tab=avaliacoes');
    exit;
}

// ── Apagar avaliação de barraca ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'apagar_av_barraca') {
    $stmt = $pdo->prepare("DELETE FROM rating_tent WHERE user_id=? AND tent_id=?");
    $stmt->execute([$uid, $_POST['tent_id']]);
    header('Location: perfil.php?tab=avaliacoes');
    exit;
}

// ── Submeter avaliação ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'avaliar') {
    $score = max(1, min(5, (int)$_POST['estrelas']));
    $comentario = trim($_POST['comentario']) ?: null;
    if ($_POST['tipo'] === 'evento') {
        $stmt = $pdo->prepare("INSERT INTO rating_events (user_id, event_id, score, comment) VALUES (?,?,?,?)
                               ON DUPLICATE KEY UPDATE score=VALUES(score), comment=VALUES(comment)");
        $stmt->execute([$uid, $_POST['item_id'], $score, $comentario]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO rating_tent (user_id, tent_id, score, comment) VALUES (?,?,?,?)
                               ON DUPLICATE KEY UPDATE score=VALUES(score), comment=VALUES(comment)");
        $stmt->execute([$uid, $_POST['item_id'], $score, $comentario]);
    }
    header('Location: perfil.php?tab=avaliacoes');
    exit;
}

// ── Buscar dados do utilizador ──
$stmt = $pdo->prepare("SELECT u.*, f.name AS fac_name, f.acronym, r.name AS role_name
                        FROM user u
                        LEFT JOIN faculty f ON f.id = u.faculty_id
                        LEFT JOIN role r ON r.id = u.role_id
                        WHERE u.id = ?");
$stmt->execute([$uid]);
$user = $stmt->fetch();

// ── Agenda ──
$agenda = $pdo->prepare("
    SELECT e.id, e.name, e.date_time, e.location, et.name AS tipo
    FROM personal_agenda pa
    JOIN event e ON e.id = pa.event_id
    JOIN event_type et ON et.id = e.event_type_id
    WHERE pa.user_id = ?
    ORDER BY e.date_time
");
$agenda->execute([$uid]);
$agenda = $agenda->fetchAll();

$agora = new DateTime();
$proxEvento = null;
foreach ($agenda as $ev) {
    if (new DateTime($ev['date_time']) > $agora) { $proxEvento = $ev; break; }
}

// Alerta 48h
$alerta48h = null;
foreach ($agenda as $ev) {
    $diff = (new DateTime($ev['date_time']))->diff($agora);
    $horas = $diff->h + ($diff->days * 24);
    if ($horas <= 48 && new DateTime($ev['date_time']) > $agora) { $alerta48h = $ev; break; }
}

// Contagens agenda
$contagensAgenda = ['Concerto' => 0, 'Cerimónia Académica' => 0, 'Atividade Cultural' => 0];
foreach ($agenda as $ev) $contagensAgenda[$ev['tipo']] = ($contagensAgenda[$ev['tipo']] ?? 0) + 1;

// ── Avaliações de eventos ──
$avEventos = $pdo->prepare("
    SELECT re.*, e.name AS ev_name, e.date_time, et.name AS tipo
    FROM rating_events re
    JOIN event e ON e.id = re.event_id
    JOIN event_type et ON et.id = e.event_type_id
    WHERE re.user_id = ?
    ORDER BY re.created_at DESC
");
$avEventos->execute([$uid]);
$avEventos = $avEventos->fetchAll();

// ── Avaliações de barracas ──
$avBarracas = $pdo->prepare("
    SELECT rt.*, t.name AS tent_name, f.name AS fac_name
    FROM rating_tent rt
    JOIN tent t ON t.id = rt.tent_id
    JOIN faculty f ON f.id = t.faculty_id
    WHERE rt.user_id = ?
    ORDER BY rt.created_at DESC
");
$avBarracas->execute([$uid]);
$avBarracas = $avBarracas->fetchAll();

$totalAv = count($avEventos) + count($avBarracas);
$somaAv = array_sum(array_column($avEventos, 'score')) + array_sum(array_column($avBarracas, 'score'));
$mediaAv = $totalAv > 0 ? round($somaAv / $totalAv, 1) : 0;

// ── Faculdades para o select ──
$faculdades = $pdo->query("SELECT id, name, acronym FROM faculty ORDER BY name")->fetchAll();

// ── Eventos e barracas para o form de avaliação ──
$todosEventos = $pdo->query("SELECT id, name FROM event ORDER BY date_time")->fetchAll();
$todasBarracas = $pdo->query("SELECT t.id, t.name FROM tent t ORDER BY t.name")->fetchAll();

// Tab activa
$tabActiva = $_GET['tab'] ?? 'tab-perfil';
if (!in_array($tabActiva, ['tab-perfil','tab-agenda','tab-avaliacoes','tab-seguranca'])) $tabActiva = 'tab-perfil';

// Helpers
$tipoClasse = ['Concerto'=>'tipo-concerto','Cerimónia Académica'=>'tipo-ceremonia','Atividade Cultural'=>'tipo-cultural'];
$mesesPT = ['01'=>'Jan','02'=>'Fev','03'=>'Mar','04'=>'Abr','05'=>'Mai','06'=>'Jun','07'=>'Jul','08'=>'Ago','09'=>'Set','10'=>'Out','11'=>'Nov','12'=>'Dez'];

function estrelas(int $score): string {
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        $html .= $i <= $score
            ? '<i class="bi bi-star-fill star-fill"></i>'
            : '<i class="bi bi-star star-empty"></i>';
    }
    return $html;
}

$iniciais = implode('', array_map(fn($w) => strtoupper($w[0]), explode(' ', $user['name'])));
$iniciais = substr($iniciais, 0, 2);

$nomeParts = explode(' ', $user['name'], 2);
$nomeP = $nomeParts[0] ?? '';
$apelidoP = $nomeParts[1] ?? '';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>O Meu Perfil – Queima das Fitas do Porto 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>

  <?php include '../includes/header.php'; ?>

  <div class="page-header">
    <div class="container">
      <p style="color:#6a0dad;font-size:0.78rem;text-transform:uppercase;letter-spacing:0.15em;margin-bottom:0.4rem">Conta · Queima das Fitas 2026</p>
      <h1>O Meu <span>Perfil</span></h1>
      <p class="mt-2">Gere as tuas informações pessoais, agenda e avaliações.</p>
    </div>
  </div>

  <!-- Tabs -->
  <div class="perfil-tabs">
    <div class="container d-flex gap-1">
      <?php foreach ([
        'tab-perfil'     => ['bi-person',      'Perfil'],
        'tab-agenda'     => ['bi-calendar3',   'A Minha Agenda'],
        'tab-avaliacoes' => ['bi-star',         'As Minhas Avaliações'],
        'tab-seguranca'  => ['bi-shield-lock',  'Segurança'],
      ] as $id => [$icon, $label]): ?>
      <button class="perfil-tab <?= $tabActiva===$id?'activo':'' ?>" onclick="mudarTab(this,'<?= $id ?>')">
        <i class="bi <?= $icon ?> me-1"></i><?= $label ?>
      </button>
      <?php endforeach; ?>
    </div>
  </div>

  <section>
    <div class="container">

      <!-- ══ TAB PERFIL ══ -->
      <div id="tab-perfil" class="tab-content <?= $tabActiva==='tab-perfil'?'activo':'' ?>">
        <?php if (!empty($msgPerfil)): ?>
        <div class="alerta-sucesso mb-3"><i class="bi bi-check-circle me-1"></i><?= htmlspecialchars($msgPerfil) ?></div>
        <?php endif; ?>
        <div class="row g-4">
          <div class="col-lg-4">
            <div class="painel text-center">
              <div class="avatar-grande mx-auto mb-3"><?= $iniciais ?></div>
              <div class="fw-bold mb-1" style="font-size:1.05rem"><?= htmlspecialchars($user['name']) ?></div>
              <div class="mb-2" style="font-size:0.8rem;color:#888"><?= htmlspecialchars($user['email']) ?></div>
              <span class="role-badge"><?= htmlspecialchars($user['role_name']) ?></span>
              <hr style="border-color:#222;margin:1.2rem 0">
              <div class="row g-3">
                <div class="col-4 mini-stat"><div class="mini-num"><?= count($agenda) ?></div><div class="mini-lbl">Eventos</div></div>
                <div class="col-4 mini-stat"><div class="mini-num"><?= $totalAv ?></div><div class="mini-lbl">Avaliações</div></div>
                <div class="col-4 mini-stat"><div class="mini-num"><?= count($avBarracas) ?></div><div class="mini-lbl">Barracas</div></div>
              </div>
              <hr style="border-color:#222;margin:1.2rem 0">
              <div style="font-size:0.75rem;color:#555"><i class="bi bi-building me-1"></i><?= htmlspecialchars($user['fac_name'] ?? 'Sem faculdade') ?></div>
            </div>
          </div>

          <div class="col-lg-8">
            <div class="painel">
              <div class="painel-titulo">Informações Pessoais</div>
              <form method="POST">
                <input type="hidden" name="acao" value="perfil">
                <div class="row g-3">
                  <div class="col-sm-6">
                    <div class="form-label-q">Nome próprio</div>
                    <input class="form-control-q" type="text" name="nome" value="<?= htmlspecialchars($nomeP) ?>" required>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-label-q">Apelido</div>
                    <input class="form-control-q" type="text" name="apelido" value="<?= htmlspecialchars($apelidoP) ?>">
                  </div>
                  <div class="col-sm-6">
                    <div class="form-label-q">E-mail</div>
                    <input class="form-control-q" type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-label-q">ID de utilizador</div>
                    <input class="form-control-q" type="text" value="#<?= $user['id'] ?>" disabled>
                  </div>
                  <div class="col-12">
                    <div class="form-label-q">Faculdade</div>
                    <select class="form-control-q" name="faculty_id">
                      <option value="">— Sem faculdade —</option>
                      <?php foreach ($faculdades as $f): ?>
                      <option value="<?= $f['id'] ?>" <?= $user['faculty_id']==$f['id']?'selected':'' ?>>
                        <?= htmlspecialchars($f['name']) ?> (<?= $f['acronym'] ?>)
                      </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-12">
                    <div class="form-label-q">Bio (opcional)</div>
                    <textarea class="form-control-q" rows="3" name="bio" placeholder="Escreve algo sobre ti..."><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
                  </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                  <button type="submit" class="btn-roxo"><i class="bi bi-check-lg me-1"></i>Guardar Alterações</button>
                  <a href="perfil.php" class="btn-outline" style="text-decoration:none">Cancelar</a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- ══ TAB AGENDA ══ -->
      <div id="tab-agenda" class="tab-content <?= $tabActiva==='tab-agenda'?'activo':'' ?>">

        <?php if ($alerta48h): ?>
        <div class="alerta-48h mb-4">
          <i class="bi bi-alarm me-2"></i><strong>Evento nas próximas 48 horas!</strong>
          O <strong><?= htmlspecialchars($alerta48h['name']) ?></strong> começa em breve ·
          <?= date('j M', strtotime($alerta48h['date_time'])) ?> às <?= date('H\hi', strtotime($alerta48h['date_time'])) ?> ·
          <?= htmlspecialchars($alerta48h['location']) ?>
        </div>
        <?php endif; ?>

        <div class="row g-4">
          <div class="col-lg-8">
            <div class="painel">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="painel-titulo mb-0">Eventos Seleccionados</div>
                <a href="events.php" style="font-size:0.78rem;color:#6a0dad;text-decoration:none"><i class="bi bi-plus me-1"></i>Adicionar eventos</a>
              </div>

              <?php if (empty($agenda)): ?>
              <div class="text-center py-4">
                <i class="bi bi-calendar-x" style="font-size:2rem;color:#333"></i>
                <p class="mt-2" style="color:#555;font-size:0.85rem">A tua agenda está vazia. <a href="events.php" style="color:#6a0dad">Adiciona eventos!</a></p>
              </div>
              <?php else: ?>
              <div class="d-flex flex-column gap-2">
                <?php foreach ($agenda as $ev):
                  $classe = $tipoClasse[$ev['tipo']] ?? 'tipo-cultural';
                  $diff = (new DateTime($ev['date_time']))->diff($agora);
                  $horas = $diff->h + ($diff->days * 24);
                  $e48h = $horas <= 48 && new DateTime($ev['date_time']) > $agora;
                ?>
                <div class="agenda-item">
                  <div class="agenda-data">
                    <div class="agenda-dia"><?= date('d', strtotime($ev['date_time'])) ?></div>
                    <div class="agenda-mes"><?= $mesesPT[date('m', strtotime($ev['date_time']))] ?></div>
                  </div>
                  <div class="flex-grow-1">
                    <div class="d-flex align-items-center gap-2">
                      <div class="agenda-nome"><?= htmlspecialchars($ev['name']) ?></div>
                      <?php if ($e48h): ?><span class="agenda-alerta"><i class="bi bi-alarm me-1"></i>&lt; 48h</span><?php endif; ?>
                    </div>
                    <div class="agenda-meta">
                      <i class="bi bi-clock me-1"></i><?= date('H\hi', strtotime($ev['date_time'])) ?> ·
                      <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($ev['location']) ?>
                    </div>
                    <div class="mt-1"><span class="evento-tipo <?= $classe ?>"><?= htmlspecialchars($ev['tipo']) ?></span></div>
                  </div>
                  <form method="POST" style="display:inline">
                    <input type="hidden" name="acao" value="remover_agenda">
                    <input type="hidden" name="event_id" value="<?= $ev['id'] ?>">
                    <button type="submit" class="btn-perigo" title="Remover da agenda"
                            onclick="return confirm('Remover este evento da agenda?')">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </div>
                <?php endforeach; ?>
              </div>
              <?php endif; ?>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="painel mb-3">
              <div class="painel-titulo">Resumo da Agenda</div>
              <div class="row g-3 text-center">
                <div class="col-6 mini-stat"><div class="mini-num"><?= count($agenda) ?></div><div class="mini-lbl">Eventos</div></div>
                <div class="col-6 mini-stat"><div class="mini-num"><?= $contagensAgenda['Concerto'] ?></div><div class="mini-lbl">Concertos</div></div>
                <div class="col-6 mini-stat"><div class="mini-num"><?= $contagensAgenda['Cerimónia Académica'] ?></div><div class="mini-lbl">Cerimónias</div></div>
                <div class="col-6 mini-stat"><div class="mini-num"><?= $contagensAgenda['Atividade Cultural'] ?></div><div class="mini-lbl">Cultural</div></div>
              </div>
            </div>
            <?php if ($proxEvento): ?>
            <div class="painel">
              <div class="painel-titulo">Próximo Evento</div>
              <div style="font-size:0.88rem;font-weight:bold;margin-bottom:0.25rem"><?= htmlspecialchars($proxEvento['name']) ?></div>
              <div style="font-size:0.75rem;color:#888"><i class="bi bi-calendar3 me-1"></i><?= date('j M', strtotime($proxEvento['date_time'])) ?> às <?= date('H\hi', strtotime($proxEvento['date_time'])) ?></div>
              <div style="font-size:0.75rem;color:#888"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($proxEvento['location']) ?></div>
              <a href="evento.php?id=<?= $proxEvento['id'] ?>" style="font-size:0.78rem;color:#6a0dad;text-decoration:none;display:inline-block;margin-top:0.6rem">Ver detalhes →</a>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- ══ TAB AVALIAÇÕES ══ -->
      <div id="tab-avaliacoes" class="tab-content <?= $tabActiva==='tab-avaliacoes'?'activo':'' ?>">
        <div class="row g-4">
          <div class="col-lg-7">
            <div class="painel">
              <div class="painel-titulo">As Minhas Avaliações</div>
              <div class="d-flex flex-column gap-3">

                <?php foreach ($avEventos as $av):
                  $classe = $tipoClasse[$av['tipo']] ?? 'tipo-cultural';
                ?>
                <div class="rating-item">
                  <div class="d-flex justify-content-between align-items-start">
                    <div>
                      <div class="rating-nome"><?= htmlspecialchars($av['ev_name']) ?></div>
                      <div class="rating-tipo"><span class="evento-tipo <?= $classe ?>"><?= $av['tipo'] ?></span> · <?= date('j M Y', strtotime($av['date_time'])) ?></div>
                    </div>
                    <div class="d-flex gap-1"><?= estrelas($av['score']) ?></div>
                  </div>
                  <?php if ($av['comment']): ?>
                  <div class="rating-comentario"><?= htmlspecialchars($av['comment']) ?></div>
                  <?php endif; ?>
                  <form method="POST" class="mt-2" style="display:inline">
                    <input type="hidden" name="acao" value="apagar_av_evento">
                    <input type="hidden" name="event_id" value="<?= $av['event_id'] ?>">
                    <button class="btn-perigo" onclick="return confirm('Apagar esta avaliação?')"><i class="bi bi-trash me-1"></i>Apagar</button>
                  </form>
                </div>
                <?php endforeach; ?>

                <?php foreach ($avBarracas as $av): ?>
                <div class="rating-item">
                  <div class="d-flex justify-content-between align-items-start">
                    <div>
                      <div class="rating-nome"><?= htmlspecialchars($av['tent_name']) ?></div>
                      <div class="rating-tipo"><span class="evento-tipo tipo-cultural">Barraca</span> · <?= date('j M Y', strtotime($av['created_at'])) ?></div>
                    </div>
                    <div class="d-flex gap-1"><?= estrelas($av['score']) ?></div>
                  </div>
                  <?php if ($av['comment']): ?>
                  <div class="rating-comentario"><?= htmlspecialchars($av['comment']) ?></div>
                  <?php endif; ?>
                  <form method="POST" class="mt-2" style="display:inline">
                    <input type="hidden" name="acao" value="apagar_av_barraca">
                    <input type="hidden" name="tent_id" value="<?= $av['tent_id'] ?>">
                    <button class="btn-perigo" onclick="return confirm('Apagar esta avaliação?')"><i class="bi bi-trash me-1"></i>Apagar</button>
                  </form>
                </div>
                <?php endforeach; ?>

                <?php if (empty($avEventos) && empty($avBarracas)): ?>
                <p style="color:#555;font-size:0.85rem">Ainda não fizeste nenhuma avaliação.</p>
                <?php endif; ?>

              </div>
            </div>
          </div>

          <div class="col-lg-5">
            <div class="painel mb-3">
              <div class="painel-titulo">Nova Avaliação</div>
              <form method="POST">
                <input type="hidden" name="acao" value="avaliar">
                <div class="mb-3">
                  <div class="form-label-q">Tipo</div>
                  <select class="form-control-q" name="tipo" id="av-tipo" onchange="this.form.submit()">
                    <option value="evento" <?= ($_GET['av_tipo']??'evento')==='evento'?'selected':'' ?>>Evento</option>
                    <option value="barraca" <?= ($_GET['av_tipo']??'')==='barraca'?'selected':'' ?>>Barraca</option>
                  </select>
                </div>
                <div class="mb-3">
                  <div class="form-label-q">Seleccionar</div>
                  <select class="form-control-q" name="item_id">
                    <?php $lista = ($_GET['av_tipo']??'evento')==='barraca' ? $todasBarracas : $todosEventos; ?>
                    <?php foreach ($lista as $item): ?>
                    <option value="<?= $item['id'] ?>"><?= htmlspecialchars($item['name']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="mb-3">
                  <div class="form-label-q">Classificação</div>
                  <div class="star-input" id="starInput">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                    <i class="bi bi-star" data-v="<?= $i ?>"></i>
                    <?php endfor; ?>
                  </div>
                  <input type="hidden" name="estrelas" id="av-estrelas" value="0">
                </div>
                <div class="mb-3">
                  <div class="form-label-q">Comentário (opcional)</div>
                  <textarea class="form-control-q" rows="3" name="comentario" placeholder="Partilha a tua experiência..."></textarea>
                </div>
                <button type="submit" class="btn-roxo w-100"><i class="bi bi-send me-1"></i>Publicar Avaliação</button>
              </form>
            </div>

            <div class="painel">
              <div class="painel-titulo">Estatísticas Pessoais</div>
              <div class="row g-3 text-center">
                <div class="col-6 mini-stat"><div class="mini-num"><?= $totalAv ?></div><div class="mini-lbl">Avaliações</div></div>
                <div class="col-6 mini-stat"><div class="mini-num"><?= $mediaAv ?></div><div class="mini-lbl">Média Dada</div></div>
                <div class="col-6 mini-stat"><div class="mini-num"><?= count($avEventos) ?></div><div class="mini-lbl">Eventos Avaliados</div></div>
                <div class="col-6 mini-stat"><div class="mini-num"><?= count($avBarracas) ?></div><div class="mini-lbl">Barracas Avaliadas</div></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ══ TAB SEGURANÇA ══ -->
      <div id="tab-seguranca" class="tab-content <?= $tabActiva==='tab-seguranca'?'activo':'' ?>">
        <div class="row g-4">
          <div class="col-lg-6">
            <div class="painel">
              <div class="painel-titulo">Alterar Palavra-passe</div>
              <?php if (!empty($msgPw)): ?>
              <div class="<?= $msgPw[0]==='ok' ? 'alerta-sucesso' : 'alerta-erro' ?> mb-3">
                <?= htmlspecialchars($msgPw[1]) ?>
              </div>
              <?php endif; ?>
              <form method="POST">
                <input type="hidden" name="acao" value="password">
                <div class="mb-3">
                  <div class="form-label-q">Palavra-passe actual</div>
                  <input class="form-control-q" type="password" name="pw_atual" placeholder="••••••••" required>
                </div>
                <div class="mb-3">
                  <div class="form-label-q">Nova palavra-passe</div>
                  <input class="form-control-q" type="password" name="pw_nova" id="pw-nova" placeholder="••••••••" oninput="verificarForca()" required>
                  <div id="forca-bar" style="height:3px;border-radius:2px;margin-top:6px;background:#222;transition:all 0.3s"></div>
                  <div id="forca-txt" style="font-size:0.7rem;color:#555;margin-top:3px"></div>
                </div>
                <div class="mb-4">
                  <div class="form-label-q">Confirmar nova palavra-passe</div>
                  <input class="form-control-q" type="password" name="pw_conf" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn-roxo"><i class="bi bi-shield-check me-1"></i>Actualizar Palavra-passe</button>
              </form>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <?php include '../includes/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Tabs
    function mudarTab(btn, id) {
      document.querySelectorAll('.perfil-tab').forEach(t => t.classList.remove('activo'));
      document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('activo'));
      btn.classList.add('activo');
      document.getElementById(id).classList.add('activo');
    }

    // Estrelas
    let estrelasSeleccionadas = 0;
    const starInput = document.getElementById('starInput');
    if (starInput) {
      starInput.addEventListener('click', e => {
        const s = e.target.closest('i'); if (!s) return;
        estrelasSeleccionadas = parseInt(s.dataset.v);
        document.getElementById('av-estrelas').value = estrelasSeleccionadas;
        renderEstrelas();
      });
      starInput.addEventListener('mouseover', e => {
        const s = e.target.closest('i'); if (!s) return;
        const v = parseInt(s.dataset.v);
        starInput.querySelectorAll('i').forEach((i, idx) => {
          i.className = idx < v ? 'bi bi-star-fill' : 'bi bi-star';
          i.style.color = idx < v ? '#6a0dad' : '#333';
        });
      });
      starInput.addEventListener('mouseleave', renderEstrelas);
    }
    function renderEstrelas() {
      if (!starInput) return;
      starInput.querySelectorAll('i').forEach((i, idx) => {
        i.className = idx < estrelasSeleccionadas ? 'bi bi-star-fill' : 'bi bi-star';
        i.style.color = idx < estrelasSeleccionadas ? '#6a0dad' : '#333';
      });
    }

    // Força da password
    function verificarForca() {
      const pw = document.getElementById('pw-nova').value;
      const bar = document.getElementById('forca-bar');
      const txt = document.getElementById('forca-txt');
      let score = 0;
      if (pw.length >= 8) score++;
      if (/[A-Z]/.test(pw)) score++;
      if (/[0-9]/.test(pw)) score++;
      if (/[^A-Za-z0-9]/.test(pw)) score++;
      const cores = ['#c0392b','#e67e22','#f1c40f','#27ae60'];
      const labels = ['Fraca','Razoável','Boa','Forte'];
      bar.style.width = (score * 25) + '%';
      bar.style.background = cores[score-1] || '#222';
      txt.textContent = pw.length ? labels[score-1] || '' : '';
      txt.style.color = cores[score-1] || '#555';
    }
  </script>
</body>
</html>