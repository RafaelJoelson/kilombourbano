<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido Recebido - ONG</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white p-8 rounded-2xl shadow-xl text-center">
        <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <h1 class="text-2xl font-bold text-gray-800 mb-2">Pedido Recebido!</h1>
        <p class="text-gray-600 mb-6">
            Olá, <strong class="text-blue-600"><?php echo htmlspecialchars($_GET['nome'] ?? 'Comprador'); ?></strong>! 
            Recebemos seu pedido e o comprovante do PIX.
        </p>

        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6 text-left">
            <p class="text-sm text-blue-800 font-medium">Próximos passos:</p>
            <ul class="text-xs text-blue-700 mt-2 list-disc list-inside space-y-1">
                <li>Nossa equipe irá conferir o pagamento.</li>
                <li>Você será contatado via <strong>WhatsApp ou E-mail</strong> para confirmar a retirada no evento ou envio.</li>
                <li><strong>Retirada:</strong> Todos os pedidos serão retirados no dia do evento no Centro Cultural Quilombo Urbano.</li>
                <li><strong>Envio para Casa:</strong> Se preferir receber em casa, o frete é por sua conta.</li>
                <li>Caso tenha dúvidas, procure o amigo que te indicou.</li>
            </ul>
        </div>

        <a href="index.php" class="inline-block bg-gray-800 text-white px-6 py-2 rounded-lg font-semibold hover:bg-gray-900 transition">
            Voltar para a Loja
        </a>
        
        <p class="text-[10px] text-gray-400 mt-8 uppercase tracking-widest italic">Obrigado por apoiar nossa ONG!</p>
    </div>

</body>
</html>