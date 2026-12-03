<?php
// INPUT FILTERING: reject non-string values and validate email addresses.
function securityEmail(array $source): string {
    $email = input($source, 'email');
    return strlen($email) <= 190 && filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : '';
}
// SESSION PROTECTION: call after successful password verification.
function establishLogin(array $user): void {
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['user_name'] = $user['name'];
}
function requireMovieLogin(): void {
    if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
}
function securityToken(): string { return $_SESSION['security_csrf'] ??= bin2hex(random_bytes(32)); }
function checkSecurityToken(): void {
    if (!hash_equals(securityToken(), input($_POST, 'csrf'))) { http_response_code(403); exit('Invalid request'); }
}
// CAPTCHA: one-use arithmetic challenge, stored server-side.
function newChallenge(): string {
    $a=random_int(1,9); $b=random_int(1,9);
    $_SESSION['captcha_answer']=(string)($a+$b);
    return "$a + $b";
}
function checkChallenge(string $answer): bool {
    $expected=$_SESSION['captcha_answer']??null;
    unset($_SESSION['captcha_answer']);
    return is_string($expected) && hash_equals($expected,$answer);
}
