<?php

$usuario = 'root';
$senha = '';
$dbname = 'db_tutorial';
$host = 'localhost';

try{

    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $usuario,$senha);


}catch(PDOException $err){
    echo $err->getMessage();
}

?>