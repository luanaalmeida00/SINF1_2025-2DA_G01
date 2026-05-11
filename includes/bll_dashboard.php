<?php
function countEventos(PDO $pdo): int {
    $stmt = $pdo->query("SELECT COUNT(*) FROM `event`");
    return (int) $stmt->fetchColumn();
}

function countArtistas(PDO $pdo): int {
    $stmt = $pdo->query("SELECT COUNT(*) FROM `artist`");
    return (int) $stmt->fetchColumn();
}

function countFaculdades(PDO $pdo): int {
    $stmt = $pdo->query("SELECT COUNT(*) FROM `faculty`");
    return (int) $stmt->fetchColumn();
}

function countUtilizadores(PDO $pdo): int {
    $stmt = $pdo->query("SELECT COUNT(*) FROM `user`");
    return (int) $stmt->fetchColumn();
}

function countBarracas(PDO $pdo): int {
    $stmt = $pdo->query("SELECT COUNT(*) FROM `tent`");
    return (int) $stmt->fetchColumn();
}

function countAvaliacoes(PDO $pdo): int {
    $stmt = $pdo->query("
        SELECT (
            (SELECT COUNT(*) FROM `rating_events`) +
            (SELECT COUNT(*) FROM `rating_tent`)
        ) AS total
    ");
    return (int) $stmt->fetchColumn();
}

?>