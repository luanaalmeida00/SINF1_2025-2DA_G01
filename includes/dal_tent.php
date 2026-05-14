<?php
/* Vai buscar uma barraca pelo id, incluindo os dados da faculdade */
function db_getTentById(PDO $pdo, int $id): array|false {
    $stmt = $pdo->prepare("
        SELECT t.*, f.name AS faculdade_nome, f.acronym AS faculdade_sigla, f.color AS faculdade_cor
        FROM tent t
        JOIN faculty f ON f.id = t.faculty_id
        WHERE t.id = ?
    ");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* Vai buscar os eventos associados a uma barraca */
function db_getTentEvents(PDO $pdo, int $tentId): array {
    $stmt = $pdo->prepare("
        SELECT e.*, et.name AS tipo_nome
        FROM event e
        JOIN event_type et ON et.id = e.event_type_id
        WHERE e.tent_id = ?
        ORDER BY e.date_time ASC
    ");
    $stmt->execute([$tentId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Vai buscar a média e total de avaliações de uma barraca */
function db_getTentRating(PDO $pdo, int $tentId): array {
    $stmt = $pdo->prepare("
        SELECT AVG(score) AS media, COUNT(*) AS total
        FROM rating_tent
        WHERE tent_id = ?
    ");
    $stmt->execute([$tentId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>