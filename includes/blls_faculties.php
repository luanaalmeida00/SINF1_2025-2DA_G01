<?php
include_once 'db.php';

/* ── Buscar todas as faculdades com horário da barraca ── */
function getFaculdades(): array {
    global $pdo;
    return $pdo->query("
        SELECT f.*, t.opening_time, t.closing_time
        FROM faculty f
        LEFT JOIN tent t ON t.faculty_id = f.id
        ORDER BY f.name
    ")->fetchAll();
}