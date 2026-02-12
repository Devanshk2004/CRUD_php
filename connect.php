<?php

$host = '127.0.0.1';
$port = '3307';       
$dbname = 'crud';    
$username = 'root';
$password = '';

try{
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname";
    $con = new PDO($dsn, $username, $password);
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $e){
    die("Connection failed: " . $e->getMessage());
}
?>