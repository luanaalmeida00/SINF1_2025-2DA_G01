<?php
include_once 'db.php';

/* ── Buscar dados completos do utilizador (com faculdade e role) ── */
function getPerfilUser(int $uid): array|false {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT u.*, f.name AS fac_name, f.acronym, r.name AS role_name
        FROM user u
        LEFT JOIN faculty f ON f.id = u.faculty_id
        LEFT JOIN role r    ON r.id = u.role_id
        WHERE u.id = ?
    ");
    $stmt->execute([$uid]);
    return $stmt->fetch();
}

/* ── Actualizar informações do perfil ── */
function actualizarPerfil(int $uid, string $nome, string $apelido, string $email, string $bio, $faculty_id): void {
    global $pdo;
    $nomeCompleto = trim($nome . ' ' . $apelido);
    $stmt = $pdo->prepare("UPDATE user SET name=?, email=?, bio=?, faculty_id=? WHERE id=?");
    $stmt->execute([
        $nomeCompleto,
        trim($email),
        trim($bio),
        $faculty_id ?: null,
        $uid
    ]);
}

/* ── Alterar palavra-passe ── 
   Retorna ['ok', mensagem] ou ['erro', mensagem] */
function alterarPassword(int $uid, string $pwAtual, string $pwNova, string $pwConf): array {
    global $pdo;
    $stmt = $pdo->prepare("SELECT password FROM user WHERE id=?");
    $stmt->execute([$uid]);
    $hash = $stmt->fetchColumn();

    if (!password_verify($pwAtual, $hash)) {
        return ['erro', 'Palavra-passe actual incorrecta.'];
    }
    if (strlen($pwNova) < 8) {
        return ['erro', 'A nova palavra-passe deve ter pelo menos 8 caracteres.'];
    }
    if ($pwNova !== $pwConf) {
        return ['erro', 'As palavras-passe não coincidem.'];
    }

    $stmt = $pdo->prepare("UPDATE user SET password=? WHERE id=?");
    $stmt->execute([password_hash($pwNova, PASSWORD_DEFAULT), $uid]);
    return ['ok', 'Palavra-passe actualizada com sucesso.'];
}

/* ── Buscar agenda do utilizador ── */
function getAgendaUser(int $uid): array {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT e.id, e.name, e.date_time, e.location, et.name AS tipo
        FROM personal_agenda pa
        JOIN event e      ON e.id  = pa.event_id
        JOIN event_type et ON et.id = e.event_type_id
        WHERE pa.user_id = ?
        ORDER BY e.date_time
    ");
    $stmt->execute([$uid]);
    return $stmt->fetchAll();
}

/* ── Remover evento da agenda ── */
function removerDaAgenda(int $uid, int $eventId): void {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM personal_agenda WHERE user_id=? AND event_id=?");
    $stmt->execute([$uid, $eventId]);
}

/* ── Buscar avaliações de eventos do utilizador ── */
function getAvaliacoesEventos(int $uid): array {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT re.*, e.name AS ev_name, e.date_time, et.name AS tipo
        FROM rating_events re
        JOIN event e       ON e.id  = re.event_id
        JOIN event_type et ON et.id = e.event_type_id
        WHERE re.user_id = ?
        ORDER BY re.created_at DESC
    ");
    $stmt->execute([$uid]);
    return $stmt->fetchAll();
}

/* ── Apagar avaliação de evento ── */
function apagarAvaliacaoEvento(int $uid, int $eventId): void {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM rating_events WHERE user_id=? AND event_id=?");
    $stmt->execute([$uid, $eventId]);
}

/* ── Buscar avaliações de barracas do utilizador ── */
function getAvaliacoesBarracas(int $uid): array {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT rt.*, t.name AS tent_name, f.name AS fac_name
        FROM rating_tent rt
        JOIN tent t    ON t.id = rt.tent_id
        JOIN faculty f ON f.id = t.faculty_id
        WHERE rt.user_id = ?
        ORDER BY rt.created_at DESC
    ");
    $stmt->execute([$uid]);
    return $stmt->fetchAll();
}

/* ── Apagar avaliação de barraca ── */
function apagarAvaliacaoBarraca(int $uid, int $tentId): void {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM rating_tent WHERE user_id=? AND tent_id=?");
    $stmt->execute([$uid, $tentId]);
}

/* ── Submeter nova avaliação (evento ou barraca) ── */
function submeterAvaliacao(int $uid, string $tipo, int $itemId, int $score, ?string $comentario): void {
    global $pdo;
    $score = max(1, min(5, $score));
    $comentario = $comentario ?: null;

    if ($tipo === 'evento') {
        $stmt = $pdo->prepare("
            INSERT INTO rating_events (user_id, event_id, score, comment) VALUES (?,?,?,?)
            ON DUPLICATE KEY UPDATE score=VALUES(score), comment=VALUES(comment)
        ");
        $stmt->execute([$uid, $itemId, $score, $comentario]);
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO rating_tent (user_id, tent_id, score, comment) VALUES (?,?,?,?)
            ON DUPLICATE KEY UPDATE score=VALUES(score), comment=VALUES(comment)
        ");
        $stmt->execute([$uid, $itemId, $score, $comentario]);
    }
}

/* ── Listar todas as faculdades ── */
function getFaculdades(): array {
    global $pdo;
    return $pdo->query("SELECT id, name, acronym FROM faculty ORDER BY name")->fetchAll();
}

/* ── Listar todos os eventos (para form de avaliação) ── */
function getTodosEventos(): array {
    global $pdo;
    return $pdo->query("SELECT id, name FROM event ORDER BY date_time")->fetchAll();
}

/* ── Listar todas as barracas (para form de avaliação) ── */
function getTodasBarracas(): array {
    global $pdo;
    return $pdo->query("SELECT t.id, t.name FROM tent t ORDER BY t.name")->fetchAll();
}
?>