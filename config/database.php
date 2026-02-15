<?php
define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASSWORD", "Root@123");
define("DB_DATABASE_NAME", "php_dev");
$conn = new mysqli(DB_HOST, DB_USER,DB_PASSWORD,DB_DATABASE_NAME);

if($conn->connect_error){
    die("Connection Failed" . $conn->connect_error);
}
