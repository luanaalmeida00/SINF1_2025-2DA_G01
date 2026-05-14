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
?>