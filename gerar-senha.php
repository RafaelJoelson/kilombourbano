<?php
require_once 'config.php';

// Configure os dados do seu usuário aqui
$usuario = 'rafael'; 
$senha_pura = 'ong2026'; // Escolha sua senha
$nome = 'Rafael Joelson';

$senha_cripto = password_hash($senha_pura, PASSWORD_DEFAULT);

try {
    $sql = "INSERT INTO usuarios_admin (usuario, senha, nome) VALUES (:user, :pass, :nome)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':user' => $usuario, ':pass' => $senha_cripto, ':nome' => $nome]);
    echo "Usuário criado com sucesso! Lembre-se de apagar este arquivo.";
} catch (Exception $e) {
    echo "Erro ao criar usuário: " . $e->getMessage();
}
?>