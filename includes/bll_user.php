<?php
include_once 'db.php';
include_once 'dal_user.php';

/* Verifica se o utilizador existe e a password está correta */
function loginUser(string $email, string $password): array|false {
    global $pdo;
    $user = db_getUserByEmail($pdo, $email);
    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

/* Verifica se o email já existe na base de dados */
function emailJaExiste(string $email): bool {
    global $pdo;
    return db_getUserByEmail($pdo, $email) !== false;
}

/* Regista um novo utilizador na base de dados */
function registarUser(string $name, string $email, string $password): void {
    global $pdo;
    $passwordHash = password_hash($password, PASSWORD_BCRYPT);
    db_createUser($pdo, $name, $email, $passwordHash);
}

/* Vai buscar todos os utilizadores para a tabela do dashboard */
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

/* Activa ou desactiva um utilizador */
function setUserState(PDO $pdo, int $id, int $state): void {
    $stmt = $pdo->prepare("UPDATE user SET state = :state WHERE id = :id");
    $stmt->execute([':state' => $state, ':id' => $id]);
}

/* Muda o role de um utilizador */
function setUserRole(PDO $pdo, int $id, int $roleId): void {
    $stmt = $pdo->prepare("UPDATE user SET role_id = :role_id WHERE id = :id");
    $stmt->execute([':role_id' => $roleId, ':id' => $id]);
}
?>