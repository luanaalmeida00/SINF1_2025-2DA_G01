<?php
/* Vai buscar um utilizador pelo email */
function db_getUserByEmail(PDO $pdo, string $email): array|false {
    $stmt = $pdo->prepare("SELECT * FROM user WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* Insere um novo utilizador na base de dados */
function db_createUser(PDO $pdo, string $name, string $email, string $passwordHash): void {
    $stmt = $pdo->prepare("INSERT INTO user (name, email, password, role_id) VALUES (?, ?, ?, 2)");
    $stmt->execute([$name, $email, $passwordHash]);
}

/* Vai buscar todos os utilizadores com o seu role */
function db_getAllUsers(PDO $pdo): array {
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

/* Actualiza o estado de um utilizador */
function db_setUserState(PDO $pdo, int $id, int $state): void {
    $stmt = $pdo->prepare("UPDATE user SET state = :state WHERE id = :id");
    $stmt->execute([':state' => $state, ':id' => $id]);
}

/* Actualiza o role de um utilizador */
function db_setUserRole(PDO $pdo, int $id, int $roleId): void {
    $stmt = $pdo->prepare("UPDATE user SET role_id = :role_id WHERE id = :id");
    $stmt->execute([':role_id' => $roleId, ':id' => $id]);
}
?>