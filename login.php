<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['usuario'];
    $pass = $_POST['senha'];

    $stmt = $pdo->prepare("SELECT * FROM usuarios_admin WHERE usuario = :user");
    $stmt->execute([':user' => $user]);
    $usuario_bd = $stmt->fetch();

    if ($usuario_bd && password_verify($pass, $usuario_bd['senha'])) {
        $_SESSION['admin_logado'] = $usuario_bd['id'];
        $_SESSION['admin_nome'] = $usuario_bd['nome'];
        header("Location: admin.php");
        exit;
    } else {
        $erro = "Usuário ou senha inválidos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login Administrativo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-200 flex items-center justify-center h-screen">
    <form method="POST" class="bg-white p-8 rounded shadow-md w-96">
        <h2 class="text-2xl font-bold mb-6 text-center">Acesso Restrito</h2>
        <?php if(isset($erro)) echo "<p class='text-red-500 mb-4'>$erro</p>"; ?>
        <input type="text" name="usuario" placeholder="Usuário" required class="w-full p-2 border mb-4 rounded">
        <input type="password" name="senha" placeholder="Senha" required class="w-full p-2 border mb-6 rounded">
        <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded font-bold hover:bg-blue-700">Entrar</button>
    </form>
</body>
</html>