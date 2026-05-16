<?php
/* Vai buscar todas as avaliações de eventos e barracas para a tabela */
function db_getAllRatings(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT
            re.id, re.score, re.comment, re.created_at, re.state,
            u.name AS user_name, u.profile_pic,
            e.name AS target_name,
            'evento' AS type,
            re.event_id AS target_id
        FROM rating_events re
        JOIN user u  ON u.id = re.user_id
        JOIN event e ON e.id = re.event_id
        UNION ALL
        SELECT
            rt.id, rt.score, rt.comment, rt.created_at, rt.state,
            u.name AS user_name, u.profile_pic,
            t.name AS target_name,
            'barraca' AS type,
            rt.tent_id AS target_id
        FROM rating_tent rt
        JOIN user u  ON u.id = rt.user_id
        JOIN tent t  ON t.id = rt.tent_id
        ORDER BY created_at DESC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Vai buscar as estatísticas gerais das avaliações */
function db_getRatingsStats(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT
            (SELECT COUNT(*) FROM rating_events) +
            (SELECT COUNT(*) FROM rating_tent) AS total,
            (SELECT COUNT(*) FROM rating_events) AS total_eventos,
            (SELECT COUNT(*) FROM rating_tent)   AS total_barracas,
            ROUND((
                SELECT (SUM(re.score) + SUM(rt.score)) /
                       (COUNT(re.id)  + COUNT(rt.id))
                FROM rating_events re, rating_tent rt
            ), 1) AS media_geral
    ");
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* Actualiza o estado de uma avaliação de evento */
function db_setRatingEventState(PDO $pdo, int $id, int $state): void {
    $stmt = $pdo->prepare("UPDATE rating_events SET state = :state WHERE id = :id");
    $stmt->execute([':state' => $state, ':id' => $id]);
}

/* Actualiza o estado de uma avaliação de barraca */
function db_setRatingTentState(PDO $pdo, int $id, int $state): void {
    $stmt = $pdo->prepare("UPDATE rating_tent SET state = :state WHERE id = :id");
    $stmt->execute([':state' => $state, ':id' => $id]);
}
?>