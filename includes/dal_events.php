<?php
/* Vai buscar um evento pelo id, incluindo o tipo e a barraca */
function db_getEventById(PDO $pdo, int $id): array|false {
    $stmt = $pdo->prepare("
        SELECT e.*, et.name AS tipo_nome, t.name AS barraca_nome
        FROM event e
        JOIN event_type et ON et.id = e.event_type_id
        LEFT JOIN tent t ON t.id = e.tent_id
        WHERE e.id = ?
    ");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* Vai buscar os artistas associados a um evento */
function db_getEventArtists(PDO $pdo, int $eventId): array {
    $stmt = $pdo->prepare("
        SELECT a.*
        FROM artist a
        JOIN event_artist ea ON ea.artist_id = a.id
        WHERE ea.event_id = ?
    ");
    $stmt->execute([$eventId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Vai buscar a média e total de avaliações de um evento */
function db_getEventRating(PDO $pdo, int $eventId): array {
    $stmt = $pdo->prepare("
        SELECT AVG(score) AS media, COUNT(*) AS total
        FROM rating_events
        WHERE event_id = ?
    ");
    $stmt->execute([$eventId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>