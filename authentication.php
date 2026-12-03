<?php
function verifyCredentials(PDO $db, string $email, string $password): array|false {
    $s = $db->prepare('SELECT id, name, password FROM users WHERE email=?');
    $s->execute([$email]);
    $row = $s->fetch(PDO::FETCH_ASSOC);
    if (!$row || !password_verify($password, $row['password'])) return false;
    unset($row['password']);
    return $row;
}
function makePasswordHash(string $password): string {
    return password_hash($password, PASSWORD_DEFAULT);
}
// After successful authentication: session_regenerate_id(true); set user ID.
// Exercise: implement registration, login form, logout POST and access checks.
