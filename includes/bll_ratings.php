<?php
include_once 'dal_rating.php';

/* ── Funções de dados ── */

function getAllRatingsForTable(PDO $pdo): array {
    return db_getAllRatings($pdo);
}

function getRatingsStats(PDO $pdo): array {
    return db_getRatingsStats($pdo);
}

function getRatingById(PDO $pdo, int $id, string $type): array|false {
    return $type === 'evento'
        ? db_getRatingEventById($pdo, $id)
        : db_getRatingTentById($pdo, $id);
}

function setRatingEventState(PDO $pdo, int $id, int $state): void {
    db_setRatingEventState($pdo, $id, $state);
}

function setRatingTentState(PDO $pdo, int $id, int $state): void {
    db_setRatingTentState($pdo, $id, $state);
}

function setRatingState(PDO $pdo, int $id, string $type, int $state): void {
    if ($type === 'evento')   setRatingEventState($pdo, $id, $state);
    if ($type === 'barraca')  setRatingTentState($pdo, $id, $state);
}

/* ── Handlers ── */

/* Trata o handler de estado na manage_ratings e redireciona */
function handleRatingState(PDO $pdo): void {
    if (isset($_GET['delete_id'], $_GET['type'])) {
        setRatingState($pdo, (int) $_GET['delete_id'], $_GET['type'], 0);
        header('Location: manage_ratings.php');
        exit;
    }
    if (isset($_GET['restore_id'], $_GET['type'])) {
        setRatingState($pdo, (int) $_GET['restore_id'], $_GET['type'], 1);
        header('Location: manage_ratings.php');
        exit;
    }
}

/* Trata o handler de estado na rating_detail e redireciona */
function handleRatingDetailState(PDO $pdo, int $id, string $type): void {
    if (isset($_GET['delete_id'])) {
        setRatingState($pdo, $id, $type, 0);
        header("Location: rating_detail.php?id=$id&type=$type");
        exit;
    }
    if (isset($_GET['restore_id'])) {
        setRatingState($pdo, $id, $type, 1);
        header("Location: rating_detail.php?id=$id&type=$type");
        exit;
    }
}

/* Vai buscar dados de navegação (anterior/próxima) para rating_detail */
function getRatingNavigation(PDO $pdo, int $id, string $type): array {
    $allIds = $type === 'evento'
        ? db_getRatingEventIds($pdo)
        : db_getRatingTentIds($pdo);
    $pos    = array_search($id, $allIds);
    return [
        'allIds' => $allIds,
        'pos'    => $pos,
        'prevId' => $pos > 0                   ? $allIds[$pos - 1] : null,
        'nextId' => $pos < count($allIds) - 1  ? $allIds[$pos + 1] : null,
        'total'  => count($allIds),
    ];
}

/* ── Lógica de formatação ── */

/* Tradução de meses */
function traduzirMesRating(string $label): string {
    return str_replace(
        ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'],
        $label
    );
}

/* Gera as iniciais de um nome */
function ratingInitials(string $name): string {
    $words = explode(' ', trim($name));
    return implode('', array_map(fn($w) => strtoupper($w[0]), array_slice($words, 0, 2)));
}

/* Devolve a cor do avatar determinística por nome */
function ratingAvatarColor(string $name): string {
    $colors = ['#457B9D','#6a0dad','#E9C46A','#8338EC','#2A9D8F','#06A77D','#F4A261','#E63946'];
    return $colors[crc32($name) % count($colors)];
}

/* Devolve a cor de texto adequada para o fundo */
function ratingTextColor(string $color): string {
    return in_array($color, ['#E9C46A', '#F4A261']) ? '#111' : '#fff';
}

/* Gera o HTML do avatar (foto ou iniciais) */
function renderRatingAvatar(array $r, string $color, string $textColor, string $size = '36px'): string {
    $name = htmlspecialchars($r['user_name']);
    if (!empty($r['profile_pic'])) {
        return '<img src="../../' . htmlspecialchars(str_replace('\\', '/', $r['profile_pic'])) . '"
                     alt="' . $name . '"
                     style="width:' . $size . ';height:' . $size . ';border-radius:50%;object-fit:cover;border:2px solid ' . $color . ';flex-shrink:0">';
    }
    return '<div class="tbl-avatar" style="background:' . $color . ';color:' . $textColor . '">'
         . ratingInitials($r['user_name']) . '</div>';
}

/* Gera o HTML das estrelas */
function renderStarsHtml(int $score): string {
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        $html .= $i <= $score
            ? '<i class="bi bi-star-fill"></i>'
            : '<i class="bi bi-star"></i>';
    }
    return $html;
}

/* Gera o HTML do badge de estado */
function renderRatingStateBadge(int $state): string {
    return $state
        ? '<span class="state-badge state-active"><i class="bi bi-check-lg"></i> Ativa</span>'
        : '<span class="state-badge state-inactive"><i class="bi bi-x-lg"></i> Inativa</span>';
}

/* Gera o HTML de todas as linhas da tabela de avaliações */
function renderRatingRows(array $ratings): string {
    $monthMap = ['Jan'=>'Jan','Feb'=>'Fev','Mar'=>'Mar','Apr'=>'Abr',
                 'May'=>'Mai','Jun'=>'Jun','Jul'=>'Jul','Aug'=>'Ago',
                 'Sep'=>'Set','Oct'=>'Out','Nov'=>'Nov','Dec'=>'Dez'];
    $html = '';
    foreach ($ratings as $r) {
        $dt        = new DateTime($r['created_at']);
        $dateDisp  = str_replace(array_keys($monthMap), array_values($monthMap), $dt->format('j M Y'));
        $color     = ratingAvatarColor($r['user_name']);
        $textColor = ratingTextColor($color);
        $initials  = ratingInitials($r['user_name']);
        $typeLabel = $r['type'] === 'evento' ? 'Evento' : 'Barraca';

        $html .= '
        <tr data-name="'  . strtolower($r['user_name'] . ' ' . $r['target_name']) . '"
            data-type="'  . $r['type']  . '"
            data-stars="' . $r['score'] . '"
            data-state="' . $r['state'] . '">
          <td>' . renderRatingAvatar($r, $color, $textColor) . '</td>
          <td><span class="tbl-name">'  . htmlspecialchars($r['user_name'])   . '</span></td>
          <td><span class="tbl-local">' . htmlspecialchars($r['target_name']) . '</span></td>
          <td><span class="tbl-tag">'   . $typeLabel . '</span></td>
          <td><span class="rating-stars-display">' . renderStarsHtml((int)$r['score']) . ' <span>' . $r['score'] . '</span></span></td>
          <td><span class="tbl-local">' . $dateDisp . '</span></td>
          <td>' . renderRatingStateBadge($r['state']) . '</td>
          <td class="tbl-actions">' . renderRatingActions($r) . '</td>
        </tr>';
    }
    return $html;
}

/* Gera o HTML dos botões de acção */
function renderRatingActions(array $r): string {
    $toggle = $r['state']
        ? '<a href="manage_ratings.php?delete_id='  . $r['id'] . '&type=' . $r['type'] . '" class="tbl-btn tbl-btn-del"     title="Desativar"><i class="bi bi-x-lg"></i></a>'
        : '<a href="manage_ratings.php?restore_id=' . $r['id'] . '&type=' . $r['type'] . '" class="tbl-btn tbl-btn-restore" title="Ativar"><i class="bi bi-check-lg"></i></a>';
    return $toggle;
}

/* Gera o rodapé com a contagem */
function renderRatingCount(array $ratings): string {
    $total = count($ratings);
    return $total . ' avaliação' . ($total !== 1 ? 'ões' : '');
}

/* Prepara todos os dados necessários para o rating_detail */
function prepararDetalheRating(PDO $pdo, int $id, string $type): array {
    $r   = getRatingById($pdo, $id, $type);
    $nav = getRatingNavigation($pdo, $id, $type);

    $monthMap  = ['Jan'=>'Jan','Feb'=>'Fev','Mar'=>'Mar','Apr'=>'Abr',
                  'May'=>'Mai','Jun'=>'Jun','Jul'=>'Jul','Aug'=>'Ago',
                  'Sep'=>'Set','Oct'=>'Out','Nov'=>'Nov','Dec'=>'Dez'];
    $dateDisp  = str_replace(
        array_keys($monthMap), array_values($monthMap),
        (new DateTime($r['created_at']))->format('j \d\e F \d\e Y · H\hi')
    );
    $color     = ratingAvatarColor($r['user_name']);
    $textColor = ratingTextColor($color);
    $typeCss   = match($r['type_name']) {
        'Concerto'            => 'tipo-concerto',
        'Cerimónia Académica' => 'tipo-ceremonia',
        'Barraca'             => 'tipo-ceremonia',
        default               => 'tipo-cultural',
    };

    return [
        'r'         => $r,
        'nav'       => $nav,
        'dateDisp'  => $dateDisp,
        'color'     => $color,
        'textColor' => $textColor,
        'typeCss'   => $typeCss,
    ];
}

/* Gera o HTML do botão de estado (para rating_detail) */
function renderRatingDetailStateButton(array $r, int $id, string $type): string {
    return $r['state']
        ? '<a href="rating_detail.php?id=' . $id . '&type=' . $type . '&delete_id='  . $id . '" class="btn-danger"><i class="bi bi-x-lg me-2"></i>Desativar</a>'
        : '<a href="rating_detail.php?id=' . $id . '&type=' . $type . '&restore_id=' . $id . '" class="btn-roxo"><i class="bi bi-check-lg me-2"></i>Ativar</a>';
}

/* Gera o HTML da navegação anterior/próxima */
function renderRatingNavigation(array $nav, string $type): string {
    $prev = $nav['prevId']
        ? '<a href="rating_detail.php?id=' . $nav['prevId'] . '&type=' . $type . '" class="rating-nav-btn"><i class="bi bi-chevron-left me-1"></i>Anterior</a>'
        : '<span class="rating-nav-btn" style="color:#333;cursor:default"><i class="bi bi-chevron-left me-1"></i>Anterior</span>';

    $next = $nav['nextId']
        ? '<a href="rating_detail.php?id=' . $nav['nextId'] . '&type=' . $type . '" class="rating-nav-btn">Próxima <i class="bi bi-chevron-right ms-1"></i></a>'
        : '<span class="rating-nav-btn" style="color:#333;cursor:default">Próxima <i class="bi bi-chevron-right ms-1"></i></span>';

    return $prev
         . '<span class="rating-nav-pos">' . ($nav['pos'] + 1) . ' de ' . $nav['total'] . '</span>'
         . $next;
}
?>