<?php
include_once 'db.php';

/* ── Buscar todos os eventos com o tipo, ordenados por data ── */
function getEventos(): array {
    global $pdo;
    return $pdo->query("
        SELECT e.*, et.name AS tipo
        FROM event e
        JOIN event_type et ON et.id = e.event_type_id
        ORDER BY e.date_time
    ")->fetchAll();
}

/* ── Agrupar eventos por dia (Y-m-d) ── */
function agruparEventosPorDia(array $eventos): array {
    $porDia = [];
    foreach ($eventos as $ev) {
        $dia = date('Y-m-d', strtotime($ev['date_time']));
        $porDia[$dia][] = $ev;
    }
    return $porDia;
}