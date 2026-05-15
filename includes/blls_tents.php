<?php
include_once 'db.php';

/* ── Buscar todas as barracas com dados da faculdade ── */
function getBarracas(): array {
    global $pdo;
    return $pdo->query("
        SELECT t.*, f.name AS fac_name, f.acronym, f.color
        FROM tent t
        JOIN faculty f ON f.id = t.faculty_id
        ORDER BY f.name
    ")->fetchAll();
}