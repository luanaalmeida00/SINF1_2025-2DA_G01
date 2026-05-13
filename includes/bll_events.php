<?php
function getEventTypes(PDO $pdo): array {
    $stmt = $pdo->query("SELECT id, name FROM event_type ORDER BY name ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getEventDays(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT DISTINCT DATE(date_time) AS day
        FROM event
        ORDER BY day ASC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAllEventsForTable(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT
            e.id,
            e.name,
            e.date_time,
            e.location,
            e.event_type_id,
            e.state,
            et.name AS type_name,
            COALESCE(ROUND(AVG(re.score), 1), 0) AS avg_rating
        FROM event e
        JOIN event_type et ON et.id = e.event_type_id
        LEFT JOIN rating_events re ON re.event_id = e.id
        GROUP BY e.id, e.name, e.date_time, e.location, e.event_type_id, e.state, et.name
        ORDER BY e.date_time ASC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getEventById(PDO $pdo, int $id): array|false {
    $stmt = $pdo->prepare("
        SELECT e.*, et.name AS type_name
        FROM event e
        JOIN event_type et ON et.id = e.event_type_id
        WHERE e.id = :id
    ");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function updateEvent(PDO $pdo, int $id, array $data): void {
    $stmt = $pdo->prepare("
        UPDATE event
        SET name           = :name,
            description    = :description,
            date_time      = :date_time,
            location       = :location,
            event_type_id  = :event_type_id,
            tent_id        = :tent_id,
            image          = :image
        WHERE id = :id
    ");
    $stmt->execute([
        ':name'          => $data['name'],
        ':description'   => $data['description'],
        ':date_time'     => $data['date_time'],
        ':location'      => $data['location'],
        ':event_type_id' => $data['event_type_id'],
        ':tent_id'       => $data['tent_id'] ?: null,
        ':image'         => $data['image'],
        ':id'            => $id,
    ]);
}
 
function getAllTents(PDO $pdo): array {
    $stmt = $pdo->query("SELECT id, name FROM tent ORDER BY name ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function setEventState(PDO $pdo, int $id, int $state): void {
    $stmt = $pdo->prepare("UPDATE event SET state = :state WHERE id = :id");
    $stmt->execute([':state' => $state, ':id' => $id]);
}

function createEvent(PDO $pdo, array $data): int {
    $stmt = $pdo->prepare("
        INSERT INTO event (name, description, date_time, location, event_type_id, tent_id, image, state)
        VALUES (:name, :description, :date_time, :location, :event_type_id, :tent_id, :image, 1)
    ");
    $stmt->execute([
        ':name'          => $data['name'],
        ':description'   => $data['description'],
        ':date_time'     => $data['date_time'],
        ':location'      => $data['location'],
        ':event_type_id' => $data['event_type_id'],
        ':tent_id'       => $data['tent_id'] ?: null,
        ':image'         => $data['image'],
    ]);
    return (int) $pdo->lastInsertId();
}
?>