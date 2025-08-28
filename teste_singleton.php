<?php

require_once "DatabaseConnection.php";

try {
    $db = DatabaseConnection::getInstance(
        'mysql:host=localhost;dbname=singleton;charset=utf8',
        'root',
        '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    $db->connect();
    $usuarios = $db->query("SELECT * FROM usuarios");
    
    foreach ($usuarios as $usuario) {
        echo "{$usuario['id']} | {$usuario['nome']} | {$usuario['email']} | {$usuario['idade']}\n";
    }
    
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
}