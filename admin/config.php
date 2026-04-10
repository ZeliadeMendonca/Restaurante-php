<?php

$dbname = 'restaurante' ;    
$host = 'localhost:3307' ;    
$dbuser =  'root';    
$dbpass = '';    

try{
    $db = new PDO("mysql:dbname=" .$dbname.";host=".$host, $dbuser, $dbpass);
} catch(PDOException $e){
    echo "Erro na Conexão" . $e->getMessage();
    exit();
}


define('BASE URL', 'http://localhost/restaurante/')

?>