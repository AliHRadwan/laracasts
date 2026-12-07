<?php

$dsn = "mysql:host=localhost;port=3306;dbname=laracasts_demo3;charset=utf8mb4";
$pdo = new PDO($dsn, 'root', '...');

$statement = $pdo->prepare("SELECT * FROM posts where id < 5");
$statement->execute();

$posts = $statement->fetchAll(PDO::FETCH_ASSOC);