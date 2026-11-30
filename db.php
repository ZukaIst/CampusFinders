<?php
/*
    CampusFinders
    File: db.php
    Branch: main

    PURPOSE:
    Establishes a connection between PHP and the MySQL database.

    REQUIREMENTS:
    - Load the database credentials from config.php.
    - Connect to MySQL using PDO.
    - Store the database connection in a variable named $pdo.
    - Use UTF-8 character encoding.
    - Handle database connection errors.

    IMPORTANT:
    - All PHP files that access the database should use this file.
    - Do not create separate database connections in other files.
    - Do not place database credentials directly in this file.
    - Use PDO prepared statements when executing SQL queries.
    - Do not display sensitive database error information to users.
*/

require "config.php";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    die("Database connection failed.");
}