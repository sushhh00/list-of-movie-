<?php
require __DIR__.'/includes/bootstrap.php';
require __DIR__.'/movie_filters.php';
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');
echo $twig->render('movie_rows.twig',['movies'=>filteredMovies($db,movieFilters($_GET))]);
