<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Receber e sanitizar dados básicos
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $whatsapp = filter_input(INPUT_POST, 'whatsapp', FILTER_SANITIZE_SPECIAL_CHARS);
    $indicador = filter_input(INPUT_POST, 'indicador', FILTER_SANITIZE_SPECIAL_CHARS);
    $endereco = filter_input(INPUT_POST, 'endereco', FILTER_SANITIZE_SPECIAL_CHARS);
    $valor_total = $_POST['valor_total_final'];
    $itens_json = $_POST['itens_carrinho']; // String JSON vinda do JS

    // 2. Lidar com o Upload do Comprovante
    if (!isset($_FILES['comprovante']) || $_FILES['comprovante']['error'] !== UPLOAD_ERR_OK) {
        die("Erro: O envio do comprovante é obrigatório.");
    }

    $extensao = pathinfo($_FILES['comprovante']['name'], PATHINFO_EXTENSION);
    $novo_nome_arquivo = time() . '_' . bin2hex(random_bytes(4)) . '.' . $extensao;

    // Diretório de uploads (absoluto para evitar problemas de path em hospedagem)
    $upload_dir_abs = __DIR__ . '/uploads/';
    if (!is_dir($upload_dir_abs)) {
        mkdir($upload_dir_abs, 0755, true);
    }

    $destino_rel = 'uploads/' . $novo_nome_arquivo; // caminho salvo no banco e usado pela web
    $destino = $upload_dir_abs . $novo_nome_arquivo; // caminho absoluto para move_uploaded_file

    // Validar tipo de arquivo (apenas imagens e PDF)
    $tipos_permitidos = ['jpg', 'jpeg', 'png', 'pdf'];
    if (!in_array(strtolower($extensao), $tipos_permitidos)) {
        die("Erro: Apenas arquivos JPG, PNG ou PDF são aceitos.");
    }

    if (move_uploaded_file($_FILES['comprovante']['tmp_name'], $destino)) {
        
        try {
            $pdo->beginTransaction();

            // 3. Processar os itens do carrinho (JSON) e recalcular total server-side
            $itens = json_decode($itens_json, true);

            if (!is_array($itens)) {
                throw new Exception('Itens do carrinho inválidos.');
            }

            $sql_item = "INSERT INTO pedido_itens (pedido_id, produto_tipo, cor, tamanho, quantidade, preco_unitario) 
                         VALUES (:pid, :tipo, :cor, :tam, :qtd, :preco)";
            $stmt_item = $pdo->prepare($sql_item);

            // Recalcular total com base nas regras conhecidas (evita manipulação client-side)
            $calculated_total = 0.0;

            // Função auxiliar para determinar preço unitário
            $determine_preco = function($nome, $cor, $client_preco = null) {
                $lower = mb_strtolower($nome);
                // Regra especial: Camisa Baby Look — preta R$59, branca R$49
                if (mb_strpos($lower, 'baby') !== false) {
                    if ($cor === 'preta') return 59.0;
                    return 49.0;
                }

                // Para outros produtos, confia no preço enviado pelo cliente como fallback numérico
                if ($client_preco !== null && is_numeric($client_preco)) {
                    return floatval($client_preco);
                }

                return 0.0;
            };

            // Primeiro inserimos o pedido com valor temporário 0, depois atualizamos com o valor recalculado
            $sql_pedido = "INSERT INTO pedidos (nome_comprador, email, whatsapp, endereco, indicado_por, valor_total, comprovante_path) 
                           VALUES (:nome, :email, :whatsapp, :endereco, :indicador, :valor, :path)";
            $stmt = $pdo->prepare($sql_pedido);

            // insere inicialmente com valor 0.0 para obter o pedido_id
            $stmt->execute([
                ':nome' => $nome,
                ':email' => $email,
                ':whatsapp' => $whatsapp,
                ':endereco' => $endereco,
                ':indicador' => $indicador,
                ':valor' => 0.0,
                ':path' => $destino
            ]);

            $pedido_id = $pdo->lastInsertId();

            foreach ($itens as $item) {
                $client_preco = isset($item['preco']) ? $item['preco'] : null;
                $unit_preco = $determine_preco($item['nome'], $item['cor'], $client_preco);
                $qtd = isset($item['qtd']) ? intval($item['qtd']) : 1;

                $stmt_item->execute([
                    ':pid'   => $pedido_id,
                    ':tipo'  => $item['nome'],
                    ':cor'   => $item['cor'],
                    ':tam'   => $item['tamanho'],
                    ':qtd'   => $qtd,
                    ':preco' => $unit_preco
                ]);

                $calculated_total += $unit_preco * $qtd;
            }

            // Atualiza o pedido com o total recalculado
            $sql_update = "UPDATE pedidos SET valor_total = :valor WHERE id = :id";
            $stmt_update = $pdo->prepare($sql_update);
            $stmt_update->execute([
                ':valor' => $calculated_total,
                ':id' => $pedido_id
            ]);

            $pdo->commit();

            header("Location: " . BASE_URL . "sucesso.php?nome=" . urlencode($nome));
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            if (file_exists($destino)) {
                unlink($destino); // Remove o arquivo se o banco falhar
            }
            die("Erro ao salvar pedido: " . $e->getMessage());
        }

            } else {
        die("Erro ao salvar o arquivo no servidor.");
    }
}