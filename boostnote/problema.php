<?php
session_start();
include 'conexao.php'; // Inclui a conexão com o banco de dados



// Lógica para registrar um problema
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id']) && isset($_POST['obs'])) {
    $id = intval($_POST['id']);
    $obs = mysqli_real_escape_string($conexao, $_POST['obs']);
    $sql = "UPDATE equipamentos SET obs = '$obs' WHERE id = $id";
    if ($conexao->query($sql) === TRUE) {
        // Redireciona para evitar reenvio do formulário
        if ($_SESSION['usuario_nivel'] != 1) {
        header("Location: problema.php?sucesso=1");
        exit();
        }
    } else {
        echo "Erro: " . $conexao->error;
    }
}

// Filtro por tipo para a lista de equipamentos (caso queira usar depois)
$filtro_tipo = isset($_GET['tipo']) ? $_GET['tipo'] : '';
$condicao = "";
if (!empty($filtro_tipo)) {
    $condicao = "AND tipo = '$filtro_tipo'";
}
?>

<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatar Problemas - BoostNote</title>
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

    <!-- Barra de navegação -->
    <nav class="w-full flex justify-between items-center py-4 px-6 fixed top-0 left-0 z-50">
        <div class="text-2xl md:text-3xl font-bold tracking-widest drop-shadow-lg">BoostNote</div>
    </nav>
    
    <div class="bg-white/10 backdrop-blur-md rounded-[2rem] p-8 md:p-14 max-w-4xl w-full text-center shadow-2xl mt-20 md:mt-28 animate-[fadeInUp_0.8s_ease-out_forwards]">

        <h1 class="text-4xl md:text-5xl font-extrabold mb-8 drop-shadow-lg">Relatar Problemas</h1>

        <!-- Formulário -->
        <div class="bg-white/10 p-6 rounded-2xl mb-8">
            <h2 class="text-2xl font-bold mb-4">Relatar um novo problema</h2>
            <form method="POST" action="problema.php" class="space-y-4">
                <div class="flex flex-col text-left">
                    <label for="equipamento_id" class="font-medium text-white/80">Escolha o Equipamento:</label>
                    <select id="equipamento_id" name="id" class="form-select bg-white/20 border-none rounded-full py-2 px-4 text-white w-full focus:outline-none focus:ring-2 focus:ring-white transition-all duration-300">
                        <option class="bg-gray-800" value="">-- Escolha --</option>
                        <?php
                        $query_select = "SELECT id, nome FROM equipamentos";
                        $result = $conexao->query($query_select);
                        while ($equipamento = $result->fetch_assoc()) {
                            echo "<option class='bg-gray-800' value='{$equipamento['id']}'>ID {$equipamento['id']} - {$equipamento['nome']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="flex flex-col text-left">
                    <label for="obs" class="font-medium text-white/80">Detalhe o Problema:</label>
                    <textarea id="obs" name="obs" class="form-textarea bg-white/20 border-none rounded-xl py-2 px-4 text-white w-full focus:outline-none focus:ring-2 focus:ring-white transition-all duration-300 resize-none" rows="3"></textarea>
                </div>
                <button type="submit" class="bg-[#00BCD4] hover:bg-[#0097A7] text-white py-2 px-6 rounded-full font-bold shadow-lg transition-colors duration-300">
                    Relatar
                </button>
            </form>
        </div>

       
        <a href="tela_inicial.php" class="mt-8 inline-block bg-white/20 hover:bg-white/30 backdrop-blur-sm transition-colors duration-300 rounded-full py-3 px-8 text-sm md:text-base font-semibold">Voltar</a>
    </div>
</body>
</html>