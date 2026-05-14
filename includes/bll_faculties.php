<?php
function getAllFacultiesForTable(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT
            f.id,
            f.name,
            f.acronym,
            f.color,
            f.state,
            COUNT(t.id) AS tent_count
        FROM faculty f
        LEFT JOIN tent t ON t.faculty_id = f.id
        GROUP BY f.id, f.name, f.acronym, f.color, f.state
        ORDER BY f.acronym ASC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function setFacultyState(PDO $pdo, int $id, int $state): void {
    $stmt = $pdo->prepare("UPDATE faculty SET state = :state WHERE id = :id");
    $stmt->execute([':state' => $state, ':id' => $id]);
}
?>