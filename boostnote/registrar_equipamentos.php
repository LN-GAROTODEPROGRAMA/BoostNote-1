<?php
session_start();
include 'conexao.php'; // Inclui a conexão com o banco de dados

// Lógica para verificar se o usuário é um administrador
if ($_SESSION['usuario_nivel'] != 1) {
    header("Location: tela_inicial.php");
    exit();
}

// Lógica para registrar um novo equipamento
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nome']) && isset($_POST['tipo'])) {
    $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
    $tipo = mysqli_real_escape_string($conexao, $_POST['tipo']);
    $obs = mysqli_real_escape_string($conexao, $_POST['obs']);
    $sql = "INSERT INTO equipamentos (nome, tipo, obs, status, professor) VALUES ('$nome', '$tipo', '$obs', 0, NULL)";
    if ($conexao->query($sql) === TRUE) {
        header("Location: registrar_equipamentos.php?sucesso=1");
        exit();
    } else {
        echo "Erro: " . $conexao->error;
    }
}

// --- FILTRO ---
$filtro_tipo = "";
if (isset($_GET['filtro_tipo']) && $_GET['filtro_tipo'] != "") {
    $filtro_tipo = mysqli_real_escape_string($conexao, $_GET['filtro_tipo']);
    $query = "SELECT * FROM equipamentos WHERE tipo = '$filtro_tipo' ORDER BY id DESC";
} else {
    $query = "SELECT * FROM equipamentos ORDER BY id DESC";
}
$res = $conexao->query($query);
?>

<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Equipamentos - BoostNote</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-[linear-gradient(-45deg,#6a11cb,#2575fc,#6a11cb,#2575fc)] bg-[length:400%_400%] animate-[gradientBG_15s_ease_infinite] text-white min-h-screen flex flex-col items-center p-4 md:p-8">

    <nav class="w-full flex justify-between items-center py-4 px-6 fixed top-0 left-0 z-50">
        <div class="text-2xl md:text-3xl font-bold tracking-widest drop-shadow-lg">BoostNote</div>
    </nav>
    
    <div class="bg-white/10 backdrop-blur-md rounded-[2rem] p-8 md:p-14 max-w-4xl w-full text-center shadow-2xl mt-20 md:mt-28 animate-[fadeInUp_0.8s_ease-out_forwards]">

        <h1 class="text-4xl md:text-5xl font-extrabold mb-8 drop-shadow-lg">Registrar Equipamentos</h1>

        <!-- Formulário de cadastro -->
        <div class="bg-white/10 p-6 rounded-2xl mb-8">
            <h2 class="text-2xl font-bold mb-4">Adicionar um novo equipamento</h2>
            <form method="POST" action="registrar_equipamentos.php" class="space-y-4">
                <div class="flex flex-col text-left">
                    <label for="nome" class="font-medium text-white/80">Nome do Equipamento:</label>
                    <input type="text" id="nome" name="nome" required
                        class="bg-white/20 border-none rounded-full py-2 px-4 text-white w-full focus:outline-none focus:ring-2 focus:ring-white transition-all">
                </div>
                <div class="flex flex-col text-left">
                    <label for="tipo" class="font-medium text-white/80">Tipo:</label>
                    <select id="tipo" name="tipo" required
                        class="bg-white/20 border-none rounded-full py-2 px-4 text-white w-full focus:outline-none focus:ring-2 focus:ring-white transition-all">
                        <option class="bg-gray-800" value="">-- Escolha --</option>
                        <option class="bg-gray-800" value="Chromebook">Chromebook</option>
                        <option class="bg-gray-800" value="Positivo">Positivo</option>
                    </select>
                </div>
                <div class="flex flex-col text-left">
                    <label for="obs" class="font-medium text-white/80">Observação:</label>
                    <textarea id="obs" name="obs"
                        class="bg-white/20 border-none rounded-xl py-2 px-4 text-white w-full focus:outline-none focus:ring-2 focus:ring-white resize-none"
                        rows="3"></textarea>
                </div>
                <button type="submit"
                    class="bg-[#00BCD4] hover:bg-[#0097A7] text-white py-2 px-6 rounded-full font-bold shadow-lg transition-colors">
                    Cadastrar
                </button>
            </form>
        </div>

        <a href="tela_adm.php"
            class="mt-8 inline-block bg-white/20 hover:bg-white/30 rounded-full py-3 px-8 text-sm md:text-base font-semibold">
            Voltar
        </a>
    </div>
</body>
</html>
