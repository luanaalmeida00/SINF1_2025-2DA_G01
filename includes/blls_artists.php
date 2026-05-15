<?php
include_once 'db.php';

/* ── Buscar todos os artistas com data e palco do primeiro concerto ── */
function getArtistas(): array {
    global $pdo;
    return $pdo->query("
        SELECT a.*, MIN(e.date_time) AS primeiro_concerto, MIN(e.location) AS palco
        FROM artist a
        LEFT JOIN event_artist ea ON ea.artist_id = a.id
        LEFT JOIN event e ON e.id = ea.event_id
        GROUP BY a.id
        ORDER BY a.name
    ")->fetchAll();
}