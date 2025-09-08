<?php

$host = '143.106.241.4';
$banco = 'cl203018';
$usuario = 'cl203018';
$senha = 'cl*28042008';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$banco;charset=utf8", 
                    $usuario, $senha);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}

?>