<?php

    function conectarBD(): PDO {
    $servername = 'localhost';
    $username   = 'root';
    $password   = '';
    $dbname     = 'empresa';
    $charset    = 'utf8mb4';

    $dsn = "mysql:host=$servername;dbname=$dbname;charset=$charset";

    return new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
}

?>