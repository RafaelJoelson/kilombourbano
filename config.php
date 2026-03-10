<?php
// Configurações do Banco de Dados

// URL base do site (use com barra final)
define('BASE_URL', 'https://lojaquilombourbano.free.nf/');

$host = 'sql201.infinityfree.com';
$db   = 'if0_41226513_kilombo';
$user = 'if0_41226513';
$pass = '2QMhPZyHSjNHV';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar: " . $e->getMessage());
}

?>