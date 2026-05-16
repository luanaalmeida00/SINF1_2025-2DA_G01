<?php
include_once 'dal_ratings.php';

/* Vai buscar todas as avaliações para a tabela */
function getAllRatingsForTable(PDO $pdo): array {
    return db_getAllRatings($pdo);
}

/* Vai buscar as estatísticas gerais */
function getRatingsStats(PDO $pdo): array {
    return db_getRatingsStats($pdo);
}

/* Activa ou desactiva uma avaliação de evento */
function setRatingEventState(PDO $pdo, int $id, int $state): void {
    db_setRatingEventState($pdo, $id, $state);
}

/* Activa ou desactiva uma avaliação de barraca */
function setRatingTentState(PDO $pdo, int $id, int $state): void {
    db_setRatingTentState($pdo, $id, $state);
}

/* Trata o handler de estado (activar/desactivar) */
function handleRatingState(PDO $pdo): void {
    $type = $_GET['type'] ?? '';
    if (isset($_GET['delete_id'])) {
        $rid = (int)$_GET['delete_id'];
        $type === 'evento'  && db_setRatingEventState($pdo, $rid, 0);
        $type === 'barraca' && db_setRatingTentState($pdo, $rid, 0);
        header('Location: manage_ratings.php');
        exit;
    }
    if (isset($_GET['restore_id'])) {
        $rid = (int)$_GET['restore_id'];
        $type === 'evento'  && db_setRatingEventState($pdo, $rid, 1);
        $type === 'barraca' && db_setRatingTentState($pdo, $rid, 1);
        header('Location: manage_ratings.php');
        exit;
    }
}

/* Devolve a paleta de cores para avatares */
function getRatingAvatarColors(): array {
    return ['#457B9D','#6a0dad','#E9C46A','#8338EC','#2A9D8F','#06A77D','#F4A261','#E63946'];
}

/* Calcula a cor do texto consoante o fundo */
function getRatingTextColor(string $color): string {
    return in_array($color, ['#E9C46A','#F4A261']) ? '#111' : '#fff';
}

/* Gera as iniciais de um nome */
function getRatingInitials(string $name): string {
    return implode('', array_map(
        fn($w) => strtoupper($w[0]),
        array_slice(explode(' ', $name), 0, 2)
    ));
}

/* Calcula a cor do avatar com base no nome */
function getRatingAvatarColor(string $name): string {
    $colors = getRatingAvatarColors();
    return $colors[crc32($name) % count($colors)];
}

/* Traduz a data para português */
function traduzirDataRating(string $createdAt): string {
    $dt = new DateTime($createdAt);
    return str_replace(
        ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'],
        $dt->format('j M Y')
    );
}

/* Gera o HTML das estrelas */
function starsHtml(int $score): string {
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        $html .= $i <= $score
            ? '<i class="bi bi-star-fill"></i>'
            : '<i class="bi bi-star"></i>';
    }
    return $html;
}

/* Gera o HTML do avatar do utilizador */
function renderRatingAvatar(array $r): string {
    $color     = getRatingAvatarColor($r['user_name']);
    $textColor = getRatingTextColor($color);
    $initials  = getRatingInitials($r['user_name']);
    $userName  = htmlspecialchars($r['user_name']);
    if (!empty($r['profile_pic'])) {
        return '<img src="../../' . htmlspecialchars(str_replace('\\', '/', $r['profile_pic'])) . '"
                alt="' . $userName . '"
                style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid ' . $color . ';">';
    }
    return '<div class="tbl-avatar" style="background:' . $color . ';color:' . $textColor . '">'
         . $initials . '</div>';
}

/* Gera o HTML do badge de estado da avaliação */
function renderRatingStateBadge(int $state): string {
    return $state
        ? '<span class="state-badge state-active"><i class="bi bi-check-lg"></i> Ativa</span>'
        : '<span class="state-badge state-inactive"><i class="bi bi-x-lg"></i> Inativa</span>';
}

/* Gera o HTML dos botões de acção da avaliação */
function renderRatingActions(array $r): string {
    $toggle = $r['state']
        ? '<a href="manage_ratings.php?delete_id='  . $r['id'] . '&type=' . $r['type'] . '" class="tbl-btn tbl-btn-del"     title="Desativar"><i class="bi bi-x-lg"></i></a>'
        : '<a href="manage_ratings.php?restore_id=' . $r['id'] . '&type=' . $r['type'] . '" class="tbl-btn tbl-btn-restore" title="Ativar"><i class="bi bi-check-lg"></i></a>';
    return '
        <a href="rating_detail.php?id=' . $r['id'] . '&type=' . $r['type'] . '" class="tbl-btn tbl-btn-view" title="Ver detalhe"><i class="bi bi-eye"></i></a>
        ' . $toggle;
}

/* Gera o HTML de todas as linhas da tabela */
function renderRatingRows(array $ratings): string {
    $html = '';
    foreach ($ratings as $r) {
        $dateDisp  = traduzirDataRating($r['created_at']);
        $typeLabel = $r['type'] === 'evento' ? 'Evento' : 'Barraca';
        $html     .= '
        <tr data-name="'  . strtolower($r['user_name'] . ' ' . $r['target_name']) . '"
            data-type="'  . $r['type']  . '"
            data-stars="' . $r['score'] . '"
            data-state="' . $r['state'] . '">
          <td>' . renderRatingAvatar($r) . '</td>
          <td><span class="tbl-name">'  . htmlspecialchars($r['user_name'])   . '</span></td>
          <td><span class="tbl-local">' . htmlspecialchars($r['target_name']) . '</span></td>
          <td><span class="tbl-tag">'   . $typeLabel . '</span></td>
          <td>
            <span class="rating-stars-display">
              ' . starsHtml((int)$r['score']) . '
              <span>' . $r['score'] . '</span>
            </span>
          </td>
          <td><span class="tbl-local">' . $dateDisp . '</span></td>
          <td>' . renderRatingStateBadge($r['state']) . '</td>
          <td class="tbl-actions">' . renderRatingActions($r) . '</td>
        </tr>';
    }
    return $html;
}

/* Gera o rodapé da tabela com o total de avaliações */
function renderRatingCount(array $ratings): string {
    $total = count($ratings);
    return $total . ' avaliação' . ($total !== 1 ? 'ões' : '');
}
?>