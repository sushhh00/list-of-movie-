<?php
require __DIR__.'/includes/bootstrap.php';
require __DIR__.'/crud.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
if (!$id) { http_response_code(400); exit('Invalid ID'); }
$movie=movieById($db,$id);
if (!$movie) { http_response_code(404); exit('Movie not found'); }
$_SESSION['movie_csrf'] ??= bin2hex(random_bytes(32));
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!hash_equals($_SESSION['movie_csrf'],input($_POST,'csrf'))) { http_response_code(403); exit('Invalid request'); }
    deleteMovie($db,$id); header('Location: index.php'); exit;
}
echo $twig->render('delete.twig',['movie'=>$movie,'csrf'=>$_SESSION['movie_csrf']]);
