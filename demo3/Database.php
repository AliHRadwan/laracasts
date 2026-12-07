<?php

class Database
{
    private $connection;

    // public function __construct()
    // {
    //     $dsn = 'mysql:host=localhost;port=3306;dbname=laracasts_demo3;charset=utf8mb4';

    //     $this->connection = new PDO($dsn, 'root', '...');
    // }


    // (Refactor 1)
    // Passing the DB config and credentials to the constructor
    // PDO instantiated with passing options array to not pass the "PDO::FETCH_ASSOC" each time
    public function __construct($config, $username = 'root', $password = '')
    {
        $dsn = "mysql:" . http_build_query($config, '', ';');
        $this->connection = new PDO($dsn, $username, $password, [
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    public function query($query)
    {
        $statement = $this->connection->prepare($query);
        $statement->execute();
        return $statement;
    }

    // (Refactor 2) using prepared statements to prevent SQL injection
    public function queryWithParams($query, $params = [])
    {
        $statement = $this->connection->prepare($query);
        $statement->execute($params);
        return $statement;
    }
}


// the structure of posts table
// CREATE TABLE `posts` (
//   `id` int NOT NULL AUTO_INCREMENT,
//   `title` varchar(255) NOT NULL,
//   PRIMARY KEY (`id`)
// ) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;