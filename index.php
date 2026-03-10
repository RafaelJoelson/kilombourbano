<?php
// Desabilitar cache para garantir que sempre a versão mais recente seja servida
header("Cache-Control: no-cache, no-store, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrinho - Kilombo Urbano</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .preview-container {
            position: relative;
            overflow: hidden;
            border-radius: 0.5rem;
            cursor: zoom-in;
        }

        .preview-container.zoomed {
            cursor: zoom-out;
        }

        #preview-img {
            transition: transform 0.2s ease;
            width: 100%;
            height: auto;
        }

        .preview-container.zoomed #preview-img {
            transform: scale(2);
            transform-origin: center;
        }

        .zoom-info {
            position: absolute;
            top: 8px;
            right: 8px;
            background: rgba(0, 0, 0, 0.6);
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.55rem;
            font-weight: bold;
            pointer-events: none;
        }
    </style>
</head>
<body class="bg-gray-100 p-4 md:p-8">

    <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold text-center text-blue-700 mb-6">👕 Loja Kilombo Urbano - Ação entre Amigos</h1>
        
        <div class="bg-gray-50 p-4 rounded-lg border mb-6">
            <div class="flex flex-col md:flex-row gap-6">
                
                <div class="w-full md:w-1/3 flex flex-col items-center justify-center bg-white border rounded shadow-inner p-2">
                    <div id="preview-container" class="preview-container w-full max-h-64 flex items-center justify-center bg-gray-100 rounded relative">
                        <img id="preview-img" src="img/camisa-branca.png" alt="Preview" class="max-h-64 object-contain">
                        <div class="zoom-info">🔍 Clique para ampliar</div>
                    </div>
                    <p class="text-xs text-gray-400 mt-2 uppercase tracking-widest">Prévia do modelo</p>
                </div>

                <div class="w-full md:w-2/3">
                    <h2 class="font-bold mb-3 text-gray-700 uppercase text-sm">Personalize seu item:</h2>
                    <div class="grid grid-cols-1 gap-3">
                        <div class="grid grid-cols-2 gap-2">
                            <select id="sel-produto" class="border p-2 rounded bg-white" onchange="atualizarPreview()">
                                <option value="Camisa" data-preco="49">Camisa (R$ 49,00)</option>
                                <option value="Camisa Baby Look" data-preco="49">Camisa Baby Look (R$ 49,00)</option>
                                <option value="Moletom" data-preco="90">Moletom (R$ 90,00)</option>
                            </select>
                            <select id="sel-cor" class="border p-2 rounded bg-white" onchange="atualizarPreview()">
                                <option value="branca">Branca</option>
                                <option value="preta">Preta</option>
                            </select>
                        </div>
                        <p id="aviso-preta" class="text-sm text-red-600 hidden mt-1">Atenção: peças na cor preta têm acréscimo de R$10.</p>
                        
                        <div class="grid grid-cols-2 gap-2">
                            <select id="sel-tamanho" class="border p-2 rounded bg-white">
                                <option value="P">P</option><option value="M">M</option>
                                <option value="G">G</option><option value="GG">GG</option>
                            </select>
                            <input type="number" id="sel-qtd" min="1" value="1" class="border p-2 rounded" placeholder="Qtd">
                        </div>
                        
                        <button type="button" onclick="adicionarAoCarrinho()" class="bg-blue-600 text-white font-bold py-3 rounded hover:bg-blue-700 shadow-md">
                            + Adicionar ao Carrinho
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <h2 class="font-bold mb-2">Itens no Pedido:</h2>
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-200 text-left text-sm">
                        <th class="p-2">Item</th>
                        <th class="p-2">Qtd</th>
                        <th class="p-2">Subtotal</th>
                        <th class="p-2">Ação</th>
                    </tr>
                </thead>
                <tbody id="lista-carrinho">
                    </tbody>
            </table>
            <div id="carrinho-vazio" class="text-center py-4 text-gray-500">Seu carrinho está vazio.</div>
        </div>

        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6 rounded">
            <p class="text-sm font-bold text-blue-800 mb-3">📍 Informações Importantes sobre Entrega:</p>
            <ul class="text-xs text-blue-700 space-y-2 list-disc list-inside">
                <li><strong>Retirada no Evento:</strong> Todos os pedidos são para retirada a partir da data do aniversário (22/03/2026) no Centro Cultural Quilombo Urbano.</li>
                <li><strong>Opção de Envio para Casa:</strong> Se você não mora em São João Del-Rei ou prefere receber em casa, o frete não está incluso.</li>
                <li>Você será contatado via WhatsApp ou E-mail para confirmar a forma de entrega.</li>
            </ul>
        </div>

        <form action="processar-pedido.php" method="POST" enctype="multipart/form-data" onsubmit="return validarEnvio()">
            <input type="hidden" name="itens_carrinho" id="input_itens">
            <input type="hidden" name="valor_total_final" id="input_total">

            <div class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Nome Completo</label>
                        <input type="text" name="nome" placeholder="Ex: João Silva" required class="border p-2 rounded w-full focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Quem te indicou?</label>
                        <input type="text" name="indicador" placeholder="Nome do amigo ou amigos" required class="border p-2 rounded w-full focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700">E-mail</label>
                        <input type="email" name="email" placeholder="seu@email.com" required class="border p-2 rounded w-full focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">WhatsApp</label>
                        <input type="tel" name="whatsapp_display" id="whatsapp" placeholder="(00) 00000-0000" maxlength="15" required class="border p-2 rounded w-full focus:ring-2 focus:ring-blue-500">
                        <input type="hidden" name="whatsapp" id="whatsapp_clean">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">Endereço Completo para Entrega</label>
                    <textarea name="endereco" rows="2" placeholder="Rua, número, bairro, cidade..." required class="border p-2 rounded w-full focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
            </div>
                
                <div class="bg-green-50 p-4 rounded border border-green-200">
                    <p class="text-xl font-bold text-green-800 text-center">TOTAL PIX: R$ <span id="total-geral">0,00</span></p>
                    <p class="text-xs text-center text-gray-600 mt-1 uppercase tracking-wider">Chave PIX: fundo.movnegrosjdr@gmail.com</p>
                    <div class="flex justify-center mt-3">
                        <img src="img/qrcode.jpg" alt="QR Code PIX" class="max-w-xs">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-sm mb-1">Upload do Comprovante (Obrigatório):</label>
                    <input type="file" name="comprovante" accept="image/*,.pdf" required class="w-full border p-2 rounded bg-white">
                </div>
                <div class="bg-yellow-50 p-4 rounded border border-yellow-200 mb-4">
                    <p class="text-xs text-yellow-800"><strong>⚠️ Lembrete:</strong> O comprovante de pagamento é obrigatório para processar seu pedido. Você será contatado em breve para confirmar a retirada.</p>
                </div>
                <button type="submit" class="w-full bg-green-600 text-white font-extrabold py-3 rounded shadow-lg hover:bg-green-700">
                    FINALIZAR PEDIDO
                </button>
            </div>
        </form>
    </div>

    <script>
        // ===== EFEITO DE ZOOM NA IMAGEM =====
        const previewContainer = document.getElementById('preview-container');
        const previewImg = document.getElementById('preview-img');

        previewContainer.addEventListener('click', function() {
            previewContainer.classList.toggle('zoomed');
            const zoomInfo = previewContainer.querySelector('.zoom-info');
            zoomInfo.textContent = previewContainer.classList.contains('zoomed') ? '🔍 Clique para reduzir' : '🔍 Clique para ampliar';
        });

        previewContainer.addEventListener('mousemove', function(e) {
            if (!previewContainer.classList.contains('zoomed')) return;

            const rect = previewContainer.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const xPercent = (x / rect.width) * 100;
            const yPercent = (y / rect.height) * 100;

            previewImg.style.transformOrigin = `${xPercent}% ${yPercent}%`;
        });

        previewContainer.addEventListener('mouseleave', function() {
            previewImg.style.transformOrigin = 'center';
        });

        // ===== MÁSCARA DE TELEFONE =====
        const tel = document.getElementById('whatsapp');

        tel.addEventListener('keypress', (e) => mascaraTelefone(e.target.value));
        tel.addEventListener('change', (e) => mascaraTelefone(e.target.value));

        function mascaraTelefone(valor) {
            valor = valor.replace(/\D/g, "");
            
            // Limita a 11 dígitos (padrão brasileiro)
            if (valor.length > 11) {
                valor = valor.slice(0, 11);
            }
            
            valor = valor.replace(/^(\d{2})(\d)/g, "($1) $2");
            valor = valor.replace(/(\d)(\d{4})$/, "$1-$2");
            tel.value = valor;
        }

        let carrinho = [];

        function adicionarAoCarrinho() {
            const prod = document.getElementById('sel-produto');
            const cor = document.getElementById('sel-cor').value;
            const tamanho = document.getElementById('sel-tamanho').value;
            const qtd = parseInt(document.getElementById('sel-qtd').value);

            // preço base vindo do atributo
            let preco = parseFloat(prod.options[prod.selectedIndex].getAttribute('data-preco'));
            const nome = prod.value;

            // Regra: Todas as peças pretas têm acréscimo de R$10
            if (cor === 'preta') {
                preco = preco + 10;
            }

            const item = {
                id: Date.now(),
                nome: nome,
                preco: preco,
                cor: cor,
                tamanho: tamanho,
                qtd: qtd
            };

            carrinho.push(item);
            atualizarInterface();
        }

        function removerDoCarrinho(id) {
            carrinho = carrinho.filter(i => i.id !== id);
            atualizarInterface();
        }

        function atualizarInterface() {
            const lista = document.getElementById('lista-carrinho');
            const vazio = document.getElementById('carrinho-vazio');
            lista.innerHTML = '';
            let total = 0;

            if (carrinho.length === 0) {
                vazio.style.display = 'block';
            } else {
                vazio.style.display = 'none';
                carrinho.forEach(item => {
                    const subtotal = item.preco * item.qtd;
                    total += subtotal;
                    lista.innerHTML += `
                        <tr class="border-b text-sm">
                            <td class="p-2">${item.nome} (${item.cor} - ${item.tamanho})</td>
                            <td class="p-2">${item.qtd}</td>
                            <td class="p-2">R$ ${subtotal.toFixed(2)}</td>
                            <td class="p-2"><button onclick="removerDoCarrinho(${item.id})" class="text-red-500 font-bold underline">Remover</button></td>
                        </tr>
                    `;
                });
            }

            document.getElementById('total-geral').innerText = total.toFixed(2).replace('.', ',');
            document.getElementById('input_itens').value = JSON.stringify(carrinho);
            document.getElementById('input_total').value = total;
        }

        function validarEnvio() {
            if (carrinho.length === 0) {
                alert("Adicione pelo menos um item ao carrinho!");
                return false;
            }
            
            // Extrai apenas os números do telefone e armazena no campo oculto
            const telefoneMascarado = document.getElementById('whatsapp').value;
            const apenasNumeros = telefoneMascarado.replace(/\D/g, "");
            
            if (apenasNumeros.length !== 11) {
                alert("Por favor, insira um número de WhatsApp válido com 11 dígitos!");
                return false;
            }
            
            document.getElementById('whatsapp_clean').value = apenasNumeros;
            return true;
        }
        function atualizarPreview() {
            const produto = document.getElementById('sel-produto').value;
            const cor = document.getElementById('sel-cor').value.toLowerCase();
            const imgElement = document.getElementById('preview-img');
            const aviso = document.getElementById('aviso-preta');

            // Mapeia nomes de produto para base de arquivo (sem espaços problemáticos)
            function getPreviewBase(prod) {
                const p = prod.toLowerCase();
                if (p.includes('baby')) return 'camisa-baby';
                if (p.includes('moletom')) return 'moletom';
                if (p.includes('camisa')) return 'camisa';
                return p.replace(/\s+/g, '-');
            }

            const base = getPreviewBase(produto);
            const novoCaminho = `img/${base}-${cor}.png`;

            // Remove o zoom quando muda a imagem
            previewContainer.classList.remove('zoomed');
            const zoomInfo = previewContainer.querySelector('.zoom-info');
            zoomInfo.textContent = '🔍 Clique para ampliar';

            // Efeito suave de troca
            imgElement.style.opacity = 0;
            setTimeout(() => {
                imgElement.src = novoCaminho;
                imgElement.style.opacity = 1;
                // Mostrar aviso se for qualquer peça preta
                if (aviso) {
                    if (cor === 'preta') {
                        aviso.classList.remove('hidden');
                    } else {
                        aviso.classList.add('hidden');
                    }
                }
            }, 200);
        }

        // Inicializar preview ao carregar a página
        document.addEventListener('DOMContentLoaded', function() {
            atualizarPreview();
        });
    </script>
</body>
</html>