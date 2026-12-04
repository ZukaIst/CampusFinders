<?php

// Load private database configuration

require __DIR__ . "/config.php";


// Establish the database connection

try {

    $pdo = new PDO(

        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",

        $username,

        $password

    );


    // Enable database exceptions

    $pdo->setAttribute(

        PDO::ATTR_ERRMODE,

        PDO::ERRMODE_EXCEPTION

    );


    // Return query results as associative arrays

    $pdo->setAttribute(

        PDO::ATTR_DEFAULT_FETCH_MODE,

        PDO::FETCH_ASSOC

    );


    // Use native prepared statements

    $pdo->setAttribute(

        PDO::ATTR_EMULATE_PREPARES,

        false

    );

} catch (PDOException $e) {

    // Record technical errors privately

    error_log($e->getMessage());


    // Display a general error to the visitor

    http_response_code(500);

    exit("Unable to connect to the database.");

}