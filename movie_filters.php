<?php
function movieFilters(array $source): array {
    $f=[];
    foreach (['q','genre','year','max_price'] as $key) {
        $v=$source[$key]??'';
        $f[$key]=is_string($v)?trim($v):'';
    }
    $f['q']=substr($f['q'],0,100);
    $f['genre']=substr($f['genre'],0,20);
    if (!preg_match('/^[0-9]{4}$/D',$f['year'])) $f['year']='';
    if (!is_numeric($f['max_price']) || (float)$f['max_price']<0 || !is_finite((float)$f['max_price'])) $f['max_price']='';
    return $f;
}
function filteredMovies(PDO $db,array $f): array {
    $sql='SELECT Movie_id AS id, Movie_name AS name, Genre AS genre, Price AS price, `Date of release` AS released FROM movies WHERE 1=1';
    $args=[];
    foreach (['q'=>'Movie_name','genre'=>'Genre'] as $key=>$column) {
        if ($f[$key]!=='') {
            $sql.=" AND $column LIKE ? ESCAPE '!'";
            $args[]='%'.strtr($f[$key],['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
        }
    }
    if ($f['year']!=='') { $sql.=' AND YEAR(`Date of release`)=?'; $args[]=$f['year']; }
    if ($f['max_price']!=='') { $sql.=' AND Price<=?'; $args[]=$f['max_price']; }
    $stmt=$db->prepare($sql.' ORDER BY Movie_id DESC');
    $stmt->execute($args);
    return $stmt->fetchAll();
}
