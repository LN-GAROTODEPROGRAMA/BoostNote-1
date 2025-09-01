<?php
session_start();
include 'conexao.php'; // Inclui a conexão com o banco de dados

// Redireciona se o usuário não for um administrador (nível 1)
if ($_SESSION['usuario_nivel'] != 1) {
    header("Location: tela_inicial.php");
    exit();
}

// Cabeçalhos para evitar cache da página
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin - BoostNote</title>
    <!-- Inclui o CDN do Tailwind CSS para todas as classes de estilo -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Inclui os ícones do Bootstrap para um visual limpo e profissional -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* Define a fonte 'Inter' para um visual moderno */
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Animação do gradiente de fundo - mantida para um efeito visual incrível */
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Efeito de hover e clique para os cards */
        .card-effect:hover {
            transform: scale(1.03);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        .card-effect:active {
            transform: scale(0.98);
        }

        /* Animação para o banner de boas-vindas */
        @keyframes slideInDown {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>
</head>
<body class="bg-[linear-gradient(-45deg,#6a11cb,#2575fc,#6a11cb,#2575fc)] bg-[length:400%_400%] animate-[gradientBG_15s_ease_infinite] text-white min-h-screen flex flex-col items-center p-4 md:p-8">

    <!-- Barra de navegação fixa no topo -->
    <nav class="w-full flex justify-between items-center py-4 px-6 fixed top-0 left-0 z-50">
        <!-- Nome do site com estilo profissional -->
        <div class="text-2xl md:text-3xl font-bold tracking-widest drop-shadow-lg">BoostNote</div>
        <!-- Botão de Sair com ícone -->
        <button id="btnSair" class="bg-white/20 hover:bg-white/30 backdrop-blur-sm transition-colors duration-300 rounded-full py-2 px-4 flex items-center gap-2 text-sm md:text-base">
            <i class="bi bi-box-arrow-right"></i> Sair
        </button>
    </nav>

    <!-- Banner de boas-vindas -->
    <div class="mt-20 md:mt-28 mb-8 text-center animate-[slideInDown_0.8s_ease-out_forwards] drop-shadow-lg">
        <h1 class="text-2xl md:text-3xl font-semibold">Painel Administrativo</h1>
        <p class="text-white/80 mt-2">Gerencie todos os equipamentos e usuários.</p>
    </div>

    <!-- Container dos cartões de ação -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 w-full max-w-7xl">
        
        <!-- Cartão "Cadastrar Equipamentos" -->
        <a href="registrar_equipamentos.php" class="card-effect bg-white/10 backdrop-blur-sm rounded-3xl p-6 md:p-8 flex flex-col items-center justify-center transition-all duration-300 ease-in-out cursor-pointer shadow-lg hover:shadow-xl">
            <i class="bi bi-laptop text-4xl md:text-5xl mb-4 text-[#00BCD4]"></i>
            <span class="text-lg md:text-xl font-semibold">Cadastrar Equipamentos</span>
        </a>

        <!-- Cartão "Devolver Equipamentos" -->
        <a href="devolver_two.php" class="card-effect bg-white/10 backdrop-blur-sm rounded-3xl p-6 md:p-8 flex flex-col items-center justify-center transition-all duration-300 ease-in-out cursor-pointer shadow-lg hover:shadow-xl">
            <i class="bi bi-arrow-repeat text-4xl md:text-5xl mb-4 text-[#00BCD4]"></i>
            <span class="text-lg md:text-xl font-semibold">Devolver Equipamentos</span>
        </a>

        <!-- Cartão "Relatar Problemas" -->
        <a href="problema.php" class="card-effect bg-white/10 backdrop-blur-sm rounded-3xl p-6 md:p-8 flex flex-col items-center justify-center transition-all duration-300 ease-in-out cursor-pointer shadow-lg hover:shadow-xl">
            <i class="bi bi-exclamation-triangle-fill text-4xl md:text-5xl mb-4 text-[#00BCD4]"></i>
            <span class="text-lg md:text-xl font-semibold">Relatar Problemas</span>
        </a>

        <!-- Cartão "Resolver Problemas" -->
        <a href="resolver.php" class="card-effect bg-white/10 backdrop-blur-sm rounded-3xl p-6 md:p-8 flex flex-col items-center justify-center transition-all duration-300 ease-in-out cursor-pointer shadow-lg hover:shadow-xl">
            <i class="bi bi-check-circle-fill text-4xl md:text-5xl mb-4 text-[#00BCD4]"></i>
            <span class="text-lg md:text-xl font-semibold">Resolver Problemas</span>
        </a>
        
        <!-- Cartão "Equipamentos Cadastrados" -->
        <a href="lista.php" class="card-effect bg-white/10 backdrop-blur-sm rounded-3xl p-6 md:p-8 flex flex-col items-center justify-center transition-all duration-300 ease-in-out cursor-pointer shadow-lg hover:shadow-xl">
            <i class="bi bi-list-check text-4xl md:text-5xl mb-4 text-[#00BCD4]"></i>
            <span class="text-lg md:text-xl font-semibold">Equipamentos Cadastrados</span>
        </a>

    </div>

    <!-- Modal de confirmação de saída (substitui o modal em HTML) -->
    <div id="modalSair" class="fixed inset-0 bg-black/50 z-50 hidden justify-center items-center p-4">
        <div class="bg-white/10 backdrop-blur-md rounded-3xl p-8 max-w-sm w-full text-center shadow-2xl">
            <h2 class="text-xl font-semibold mb-6">Tem certeza que deseja sair?</h2>
            <div class="flex justify-center gap-4">
                <a href="logout.php" id="confirmarSair" class="py-3 px-8 font-bold border-2 border-white rounded-full bg-white text-purple-600 no-underline transition-all duration-300 hover:bg-purple-600 hover:text-white">Sim</a>
                <button id="cancelarSair" class="py-3 px-8 font-bold border-2 border-white rounded-full bg-transparent text-white no-underline transition-all duration-300 hover:bg-white hover:text-purple-600">Cancelar</button>
            </div>
        </div>
    </div>

    <!-- JavaScript para o modal de saída -->
    <script>
        document.getElementById("btnSair").addEventListener("click", function(e) {
            e.preventDefault();
            document.getElementById("modalSair").style.display = "flex";
        });

        document.getElementById("cancelarSair").addEventListener("click", function() {
            document.getElementById("modalSair").style.display = "none";
        });

        // O link "Sim" no modal já aponta para logout.php, então não precisa de JS adicional para isso
    </script>
</body>
</html>
