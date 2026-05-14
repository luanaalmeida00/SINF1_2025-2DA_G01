<?php
/* Vai buscar um artista pelo id */
function db_getArtistById(PDO $pdo, int $id): array|false {
    $stmt = $pdo->prepare("SELECT * FROM artist WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* Vai buscar os concertos de um artista */
function db_getArtistConcerts(PDO $pdo, int $artistId): array {
    $stmt = $pdo->prepare("
        SELECT e.*
        FROM event e
        JOIN event_artist ea ON ea.event_id = e.id
        WHERE ea.artist_id = ?
        ORDER BY e.date_time ASC
    ");
    $stmt->execute([$artistId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>