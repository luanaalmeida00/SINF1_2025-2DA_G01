<?php
include 'includes/db.php';

$users = [
    1 => 'admin123',
    2 => 'ana123',
    3 => 'bruno123',
    4 => 'catarina123',
    5 => 'diogo123',
    6 => 'erica123',
];

foreach ($users as $id => $pass) {
    $hash = password_hash($pass, PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("UPDATE user SET password = ? WHERE id = ?");
    $stmt->execute([$hash, $id]);
    echo "Utilizador $id atualizado.<br>";
}
echo "Feito!";
?>