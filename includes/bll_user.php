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
?>