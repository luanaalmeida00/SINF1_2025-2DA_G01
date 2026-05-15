<?php
include_once 'db.php';
include_once 'dal_user.php';

/* Verifica se o utilizador existe e a password está correta */
function loginUser(string $email, string $password): array|false {
    global $pdo;

    $user = db_getUserByEmail($pdo, $email);

    // LOGIN SEM HASH
    if ($user && $password == $user['password']) {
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

    // REGISTO SEM HASH
    db_createUser($pdo, $name, $email, $password);
}

/* Vai buscar todos os utilizadores para a tabela do dashboard */
function getAllUsersForTable(PDO $pdo): array {
    return db_getAllUsers($pdo);
}

/* Activa ou desactiva um utilizador */
function setUserState(PDO $pdo, int $id, int $state): void {
    db_setUserState($pdo, $id, $state);
}

/* Muda o role de um utilizador */
function setUserRole(PDO $pdo, int $id, int $roleId): void {
    db_setUserRole($pdo, $id, $roleId);
}

/* Verifica se o formulário foi submetido e trata o registo */
function processarRegisto(): array {

    if (
        empty($_POST['name']) ||
        empty($_POST['email']) ||
        empty($_POST['password']) ||
        empty($_POST['password_confirm'])
    ) {
        return ['erro' => '', 'sucesso' => ''];
    }

    if ($_POST['password'] !== $_POST['password_confirm']) {
        return ['erro' => 'As passwords não coincidem.', 'sucesso' => ''];
    }

    if (emailJaExiste($_POST['email'])) {
        return ['erro' => 'Este email já está registado.', 'sucesso' => ''];
    }

    registarUser(
        $_POST['name'],
        $_POST['email'],
        $_POST['password']
    );

    return [
        'erro' => '',
        'sucesso' => 'Conta criada com sucesso! Podes fazer login agora.'
    ];
}
?>