<?php
require_once 'config.php';

// Configure os dados do seu usuário aqui
$usuario = 'admin'; 
$senha_pura = 'admin'; // Escolha sua senha
$nome = 'Administrador'; // Nome do usuário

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