<?php
require __DIR__.'/includes/bootstrap.php';
require __DIR__.'/movie_filters.php';
$filters = movieFilters($_GET);
echo $twig->render('index.twig', ['movies'=>filteredMovies($db,$filters), 'filters'=>$filters]);
