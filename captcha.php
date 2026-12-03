<?php
function captchaQuestion(): string {
    $a = random_int(1, 9); $b = random_int(1, 9);
    $_SESSION['captcha_answer'] = (string) ($a + $b);
    return "$a + $b = ?";
}
function checkCaptcha(string $answer): bool {
    $expected = $_SESSION['captcha_answer'] ?? null;
    unset($_SESSION['captcha_answer']);
    return is_string($expected) && hash_equals($expected, trim($answer));
}
