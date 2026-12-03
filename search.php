<?php
function findMovies(PDO $db, string $name, string $genre, ?int $year): array {
    $sql = 'SELECT Movie_id AS id, Movie_name AS name, Genre AS genre FROM movies WHERE Movie_name LIKE ?';
    $args = ['%' . $name . '%'];
    if ($genre !== '') { $sql .= ' AND Genre = ?'; $args[] = $genre; }
    if ($year !== null) { $sql .= ' AND YEAR(`Date of release`) = ?'; $args[] = $year; }
    $s = $db->prepare($sql . ' ORDER BY Movie_name LIMIT 50');
    $s->execute($args);
    return $s->fetchAll(PDO::FETCH_ASSOC);
}
