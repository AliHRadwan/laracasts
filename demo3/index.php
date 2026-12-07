<?php

// require_once __DIR__ . '/pdo.php';
require_once __DIR__ . '/Database.php';
$config = require_once __DIR__ . '/config.php';

// $connection = new Database();

// (Refactor 1) passing the DB config and credentials to the constructor
$connection = new Database($config['db-config'], $config['db-cred']['username'], $config['db-cred']['password']);

// fetchAll -> return an array of arrays (multiple records)
// Without "PDO::FETCH_ASSOC", the fetch method will return a duplicate mixed array (indexed and associative)
$statement = $connection->query("SELECT * FROM posts");
$posts = $statement->fetchAll(PDO::FETCH_ASSOC);

foreach ($posts as $post) {
    echo "<li>{$post['title']}</li>";
}

// fetch -> return an array (one record)
$statement = $connection->query('SELECT * FROM posts WHERE id = 1;');
$post = $statement->fetch(PDO::FETCH_ASSOC);
echo "<br><hr>";
echo "<li>{$post['title']}</li>";


// (Refactor 1) fetch -> after PDO instantiated with passing options array
// So we don't need to pass the "PDO::FETCH_ASSOC" each time
$statement = $connection->query('SELECT * FROM posts WHERE id = 2;');
$post = $statement->fetch();
echo "<br><hr>";
echo "<li>{$post['title']}</li>";


// (Refactor 2) using prepared statements to prevent SQL injection
$id = $_GET['id'];
// $statement = $connection->queryWithParams('SELECT * FROM posts WHERE id = ?', [$id]);
$statement = $connection->queryWithParams('SELECT * FROM posts WHERE id = :id', ['id' => $id]);
$post = $statement->fetch();
echo "<br><hr>";
if ($post) {
    echo "<li>{$post['title']}</li>";
} else {
    echo "NO id is passed, or NO data returned";
}
