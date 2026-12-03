<?php
function movieById(PDO $db, int $id): array|false {
    $s = $db->prepare('SELECT * FROM movies WHERE Movie_id = ?');
    $s->execute([$id]);
    return $s->fetch(PDO::FETCH_ASSOC);
}
function updateMovie(PDO $db, int $id, string $name, string $genre, float $price, string $date): void {
    // Caller must validate fields, authorisation and CSRF before calling.
    $s = $db->prepare('UPDATE movies SET Movie_name=?, Genre=?, Price=?, `Date of release`=? WHERE Movie_id=?');
    $s->execute([$name, $genre, $price, $date, $id]);
}
function deleteMovie(PDO $db, int $id): void {
    // Caller must verify POST, authorisation and CSRF.
    $s = $db->prepare('DELETE FROM movies WHERE Movie_id=?');
    $s->execute([$id]);
}
