<?php
require __DIR__.'/includes/bootstrap.php';
require __DIR__.'/crud.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
if (!$id) { http_response_code(400); exit('Invalid ID'); }
$movie=movieById($db,$id);
if (!$movie) { http_response_code(404); exit('Movie not found'); }
$_SESSION['movie_csrf'] ??= bin2hex(random_bytes(32));
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!hash_equals($_SESSION['movie_csrf'],input($_POST,'csrf'))) { http_response_code(403); exit('Invalid request'); }
    $name=input($_POST,'name'); $genre=input($_POST,'genre'); $released=input($_POST,'released');
    $price=filter_var(input($_POST,'price'),FILTER_VALIDATE_FLOAT);
    $date=DateTime::createFromFormat('!Y-m-d',$released);
    if (!$name || strlen($name)>100 || !$genre || strlen($genre)>20 || $price===false || !is_finite($price) || $price<0 || !$date || $date->format('Y-m-d')!==$released) { $error='Invalid movie details'; }
    else { updateMovie($db,$id,$name,$genre,$price,$released); header('Location: index.php'); exit; }
}
echo $twig->render('edit.twig',['movie'=>$movie,'csrf'=>$_SESSION['movie_csrf'],'error'=>$error]);
