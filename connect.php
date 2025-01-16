<?php
    // Database connection parameters
    $servername = "localhost";
    $username = "root";     // Your MySQL username
    $password = "";         // Your MySQL password (default is empty for localhost)
    $dbname = "barbershop"; // Your database name

    // Data Source Name (DSN) for PDO
    $dsn = "mysql:host=$servername;dbname=$dbname";

    // PDO options
    $options = array(
        PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8', // Set UTF-8 encoding
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION      // Enable exception mode for better error handling
    );

    // Try to establish a connection to the database
    try {
        $con = new PDO($dsn, $username, $password, $options);
        // Connection successful message (optional)
        // echo 'Connected successfully!';
    } catch (PDOException $ex) {
        // If there is an error, display it and stop script execution
        echo "Failed to connect to the database: " . $ex->getMessage();
        die();
    }
?>
