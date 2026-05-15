<?php
function getAllArtistsForTable(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT
            a.id,
            a.name,
            a.genre,
            a.country,
            a.image,
            a.state,
            COUNT(ea.event_id) AS event_count
        FROM artist a
        LEFT JOIN event_artist ea ON ea.artist_id = a.id
        GROUP BY a.id, a.name, a.genre, a.country, a.image, a.state
        ORDER BY a.name ASC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function setArtistState(PDO $pdo, int $id, int $state): void {
    $stmt = $pdo->prepare("UPDATE artist SET state = :state WHERE id = :id");
    $stmt->execute([':state' => $state, ':id' => $id]);
}

function getArtistById(PDO $pdo, int $id): array|false {
    $stmt = $pdo->prepare("SELECT * FROM artist WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getArtistEvents(PDO $pdo, int $artistId): array {
    $stmt = $pdo->prepare("
        SELECT event_id FROM event_artist WHERE artist_id = :id
    ");
    $stmt->execute([':id' => $artistId]);
    return array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'event_id');
}

function getAllConcerts(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT id, name FROM event
        WHERE event_type_id = 2 AND state = 1
        ORDER BY date_time ASC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function updateArtist(PDO $pdo, int $id, array $data): void {
    $stmt = $pdo->prepare("
        UPDATE artist
        SET name      = :name,
            genre     = :genre,
            country   = :country,
            biography = :biography,
            image     = :image
        WHERE id = :id
    ");
    $stmt->execute([
        ':name'      => $data['name'],
        ':genre'     => $data['genre'],
        ':country'   => $data['country'],
        ':biography' => $data['biography'],
        ':image'     => $data['image'],
        ':id'        => $id,
    ]);

    // Atualizar eventos associados: apagar os antigos e inserir os novos
    $pdo->prepare("DELETE FROM event_artist WHERE artist_id = :id")
        ->execute([':id' => $id]);

    foreach ($data['event_ids'] as $eventId) {
        $pdo->prepare("INSERT INTO event_artist (event_id, artist_id) VALUES (:event_id, :artist_id)")
            ->execute([':event_id' => $eventId, ':artist_id' => $id]);
    }
}

function createArtist(PDO $pdo, array $data): int {
    $stmt = $pdo->prepare("
        INSERT INTO artist (name, genre, country, biography, image, state)
        VALUES (:name, :genre, :country, :biography, :image, 1)
    ");
    $stmt->execute([
        ':name'      => $data['name'],
        ':genre'     => $data['genre'],
        ':country'   => $data['country'],
        ':biography' => $data['biography'],
        ':image'     => $data['image'],
    ]);

    $artistId = (int) $pdo->lastInsertId();

    // Associar eventos
    foreach ($data['event_ids'] as $eventId) {
        $pdo->prepare("INSERT INTO event_artist (event_id, artist_id) VALUES (:event_id, :artist_id)")
            ->execute([':event_id' => $eventId, ':artist_id' => $artistId]);
    }

    return $artistId;
}

/* Vai buscar os dados do artista e gera as iniciais para o avatar */
function getArtistDetail(PDO $pdo, int $id): array|false {
    $artista = db_getArtistById($pdo, $id);
    if (!$artista) return false;

    /* Gera as iniciais */
    $palavras = explode(' ', $artista['name']);
    $iniciais = '';
    foreach ($palavras as $p) {
        $iniciais .= strtoupper($p[0]);
        if (strlen($iniciais) >= 2) break;
    }
    $artista['iniciais'] = $iniciais;

    return $artista;
}

/* Vai buscar os concertos do artista */
function getArtistConcerts(PDO $pdo, int $artistId): array {
    return db_getArtistConcerts($pdo, $artistId);
}
?>