<?php
function dbConnect() {

    $server = "mysql:host=localhost;dbname=school_db";
    $user = "root";
    $password = "";

    try {
        $con = new PDO($server, $user, $password);
        $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $con;

    } catch (PDOException $e) {
        die("Database Connection Error: " . $e->getMessage());
    }
}
?>
