<?php
include_once 'dal_tent.php';

/* ── Funções de dados ── */

function getAllTentsForTable(PDO $pdo): array {
    return db_getAllTents($pdo);
}

function getTentById(PDO $pdo, int $id): array|false {
    return db_getTentById($pdo, $id);
}

function setTentState(PDO $pdo, int $id, int $state): void {
    db_setTentState($pdo, $id, $state);
}

function updateTent(PDO $pdo, int $id, array $data): void {
    db_updateTent($pdo, $id, $data);
}

function createTent(PDO $pdo, array $data): int {
    return db_createTent($pdo, $data);
}

function getAllFaculties(PDO $pdo): array {
    return db_getAllFaculties($pdo);
}

/* ── Handlers ── */

/* Trata o handler de estado (activar/desactivar) e redireciona */
function handleTentState(PDO $pdo): void {
    if (isset($_GET['delete_id'])) {
        $id = (int) $_GET['delete_id'];
        if ($id > 0) setTentState($pdo, $id, 0);
        header('Location: manage_tents.php');
        exit;
    }
    if (isset($_GET['restore_id'])) {
        $id = (int) $_GET['restore_id'];
        if ($id > 0) setTentState($pdo, $id, 1);
        header('Location: manage_tents.php');
        exit;
    }
}

/* ── Lógica de formatação ── */

/* Formata uma hora "HH:MM:SS" em "20h" ou "3h30" */
function formatHour(string $time): string {
    $h = (int) substr($time, 0, 2);
    $m = substr($time, 3, 2);
    return $h . 'h' . ($m !== '00' ? $m : '');
}
