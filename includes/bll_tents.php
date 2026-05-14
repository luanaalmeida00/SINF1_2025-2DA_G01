<?php
function getAllTentsForTable(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT
            t.id,
            t.name,
            t.location,
            t.opening_time,
            t.closing_time,
            t.image,
            t.state,
            f.name    AS faculty_name,
            f.acronym AS faculty_acronym,
            f.color   AS faculty_color,
            COALESCE(ROUND(AVG(rt.score), 1), 0) AS avg_rating
        FROM tent t
        JOIN faculty f ON f.id = t.faculty_id
        LEFT JOIN rating_tent rt ON rt.tent_id = t.id
        GROUP BY t.id, t.name, t.location, t.opening_time, t.closing_time, t.image, t.state,
                 f.name, f.acronym, f.color
        ORDER BY f.acronym ASC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
 
function getTentById(PDO $pdo, int $id): array|false {
    $stmt = $pdo->prepare("
        SELECT t.*, f.name AS faculty_name, f.acronym AS faculty_acronym
        FROM tent t
        JOIN faculty f ON f.id = t.faculty_id
        WHERE t.id = :id
    ");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
 
function setTentState(PDO $pdo, int $id, int $state): void {
    $stmt = $pdo->prepare("UPDATE tent SET state = :state WHERE id = :id");
    $stmt->execute([':state' => $state, ':id' => $id]);
}
 
function getAllFaculties(PDO $pdo): array {
    $stmt = $pdo->query("SELECT id, name, acronym FROM faculty ORDER BY acronym ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
 
function createTent(PDO $pdo, array $data): int {
    $stmt = $pdo->prepare("
        INSERT INTO tent (name, faculty_id, location, opening_time, closing_time, description, image, state)
        VALUES (:name, :faculty_id, :location, :opening_time, :closing_time, :description, :image, 1)
    ");
    $stmt->execute([
        ':name'         => $data['name'],
        ':faculty_id'   => $data['faculty_id'],
        ':location'     => $data['location'],
        ':opening_time' => $data['opening_time'],
        ':closing_time' => $data['closing_time'],
        ':description'  => $data['description'],
        ':image'        => $data['image'],
    ]);
    return (int) $pdo->lastInsertId();
}
 
function updateTent(PDO $pdo, int $id, array $data): void {
    $stmt = $pdo->prepare("
        UPDATE tent
        SET name         = :name,
            faculty_id   = :faculty_id,
            location     = :location,
            opening_time = :opening_time,
            closing_time = :closing_time,
            description  = :description,
            image        = :image
        WHERE id = :id
    ");
    $stmt->execute([
        ':name'         => $data['name'],
        ':faculty_id'   => $data['faculty_id'],
        ':location'     => $data['location'],
        ':opening_time' => $data['opening_time'],
        ':closing_time' => $data['closing_time'],
        ':description'  => $data['description'],
        ':image'        => $data['image'],
        ':id'           => $id,
    ]);
}
/* parte dos details */
/* Vai buscar os dados completos de uma barraca para a página de detalhe */
function getTentDetail(PDO $pdo, int $id): array|false {
    return db_getTentById($pdo, $id);
}

/* Vai buscar os eventos da barraca e define o badge de cada um */
function getTentEventsWithBadge(PDO $pdo, int $tentId): array {
    $eventos = db_getTentEvents($pdo, $tentId);

    foreach ($eventos as &$evento) {
        $badge_class = 'tipo-cultural';
        if ($evento['event_type_id'] == 2) $badge_class = 'tipo-concerto';
        if ($evento['event_type_id'] == 1) $badge_class = 'tipo-ceremonia';
        $evento['badge_class'] = $badge_class;
    }

    return $eventos;
}

/* Vai buscar o rating da barraca */
function getTentRating(PDO $pdo, int $tentId): array {
    return db_getTentRating($pdo, $tentId);
}
?>
