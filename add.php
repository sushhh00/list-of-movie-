<?php
require_once __DIR__ . '/includes/bootstrap.php';
$_SESSION['add_csrf'] ??= bin2hex(random_bytes(32));
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = input($_POST, 'name');
    $genre = input($_POST, 'genre');
    $price = filter_var(input($_POST, 'price'), FILTER_VALIDATE_FLOAT);
    $released = input($_POST, 'released');
    $date = DateTime::createFromFormat('!Y-m-d', $released);
    if (!hash_equals($_SESSION['add_csrf'], input($_POST, 'csrf'))) {
        $error = 'Invalid request.';
    } elseif ($name === '' || strlen($name) > 100 || $genre === '' || strlen($genre) > 20 || $price === false || $price < 0 || !$date || $date->format('Y-m-d') !== $released) {
        $error = 'Please enter valid movie details.';
    } else {
        $stmt = $db->prepare('INSERT INTO movies (Movie_name, Genre, Price, `Date of release`) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $genre, $price, $released]);
        header('Location: index.php');
        exit;
    }
}
echo $twig->render('add.twig', ['error' => $error, 'csrf' => $_SESSION['add_csrf']]);
