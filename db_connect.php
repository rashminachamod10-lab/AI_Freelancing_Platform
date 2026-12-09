<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "ai_freelancing_db";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    echo "Database Connected Successfully!";
}

?>