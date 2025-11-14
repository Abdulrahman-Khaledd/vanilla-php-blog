<?php 

$host = "127.0.0.1";
$db_name = "phpblog";
$db_charset = "utf8mb4";
$username = "root";
$password = "";
$pdo_options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
];

try{

    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=$db_charset",$username,$password,$pdo_options);

    // echo "Connected successfully!";

}catch(PDOException $e){
    die("Connection failed:" . $e->getMessage());
}

?>