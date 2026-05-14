<?php
include_once 'db.php';

/* aqui verifica se o utilizador existe e se a password está correta
   Retorna o array do utilizador se ok, false se não. */
function loginUser($email, $password) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM user WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

/* aqui verifica se o email já existe na BD */
function emailJaExiste($email) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id FROM user WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch() !== false;
}

/* aqui regista um novo utilizador na BD */
function registarUser($name, $email, $password) {
    global $pdo;
    $passwordHash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("INSERT INTO user (name, email, password, role_id) VALUES (?, ?, ?, 2)");
    $stmt->execute([$name, $email, $passwordHash]);
}

function getAllUsersForTable(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT
            u.id,
            u.name,
            u.email,
            u.profile_pic,
            u.state,
            r.name AS role_name,
            r.id   AS role_id
        FROM user u
        JOIN role r ON r.id = u.role_id
        ORDER BY u.name ASC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function setUserState(PDO $pdo, int $id, int $state): void {
    $stmt = $pdo->prepare("UPDATE user SET state = :state WHERE id = :id");
    $stmt->execute([':state' => $state, ':id' => $id]);
}

function setUserRole(PDO $pdo, int $id, int $roleId): void {
    $stmt = $pdo->prepare("UPDATE user SET role_id = :role_id WHERE id = :id");
    $stmt->execute([':role_id' => $roleId, ':id' => $id]);
}
?>