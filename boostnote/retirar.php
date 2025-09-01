<?php
session_start();
include 'conexao.php'; // Inclui a conexão com o banco de dados

// 🔒 Verifica se usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$usuario_id = intval($_SESSION['usuario_id']);

// ✅ Lógica para retirar o equipamento
if (isset($_GET['retirar'])) {
    $id = intval($_GET['retirar']);

    $stmt = $conexao->prepare("
        UPDATE equipamentos 
        SET status = 1, professor = ? 
        WHERE id = ? AND status = 0
    ");
    if ($stmt) {
        $stmt->bind_param("ii", $usuario_id, $id);
        $stmt->execute();
        $stmt->close();
    } else {
        die("Erro na preparação da query: " . $conexao->error);
    }

    header("Location: retirar.php");
    exit();
}

// ✅ Lógica para filtrar por tipo (seguro)
$tipoSelecionado = isset($_GET['tipo']) ? trim($_GET['tipo']) : '';
$tiposPermitidos = ["Chromebook", "Positivo"];
$sql = "SELECT * FROM equipamentos WHERE status = 0";
$params = [];
$types = "";

if (!empty($tipoSelecionado) && in_array($tipoSelecionado, $tiposPermitidos)) {
    $sql .= " AND tipo = ?";
    $params[] = $tipoSelecionado;
    $types .= "s";
}

$stmt = $conexao->prepare($sql);
if ($stmt) {
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    die("Erro na preparação da query: " . $conexao->error);
}
?>

<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Retirar Equipamentos - BoostNote</title>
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

    <!-- Navbar -->
    <nav class="w-full flex justify-between items-center py-4 px-6 fixed top-0 left-0 z-50">
        <div class="text-2xl md:text-3xl font-bold tracking-widest drop-shadow-lg">BoostNote</div>
    </nav>
    
    <!-- Container -->
    <div class="bg-white/10 backdrop-blur-md rounded-[2rem] p-8 md:p-14 max-w-4xl w-full text-center shadow-2xl mt-20 md:mt-28 animate-[fadeInUp_0.8s_ease-out_forwards]">

        <h1 class="text-4xl md:text-5xl font-extrabold mb-8 drop-shadow-lg">Retirar Equipamento</h1>

        <!-- Filtro -->
        <div class="flex flex-col sm:flex-row items-center justify-between mb-6 space-y-4 sm:space-y-0">
            <label for="filterSelect" class="font-medium text-lg">Filtrar por Tipo:</label>
            <form method="get" action="retirar.php" class="w-full sm:w-auto">
                <select class="form-select bg-white/20 border-none rounded-full py-2 px-4 text-white w-full sm:w-auto focus:outline-none focus:ring-2 focus:ring-white transition-all duration-300" id="filterSelect" name="tipo" onchange="this.form.submit()">
                    <option class="bg-gray-800" value="" <?= $tipoSelecionado == '' ? 'selected' : '' ?>>Todos</option>
                    <option class="bg-gray-800" value="Chromebook" <?= $tipoSelecionado == 'Chromebook' ? 'selected' : '' ?>>Chromebook</option>
                    <option class="bg-gray-800" value="Positivo" <?= $tipoSelecionado == 'Positivo' ? 'selected' : '' ?>>Positivo</option>
                </select>
            </form>
        </div>

        <!-- Tabela -->
        <div class="table-responsive w-full overflow-x-auto">
            <table class="w-full text-left rounded-xl overflow-hidden bg-white/10 backdrop-blur-sm shadow-xl border-collapse">
                <thead class="bg-white/20">
                    <tr>
                        <th class="p-4 text-sm md:text-base font-semibold text-white/90">Nome</th>
                        <th class="p-4 text-sm md:text-base font-semibold text-white/90">Tipo</th>
                        <th class="p-4 text-sm md:text-base font-semibold text-white/90">Obs</th>
                        <th class="p-4 text-sm md:text-base font-semibold text-white/90 text-center">Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                      if ($resultado && $resultado->num_rows > 0) {
                          while ($equipamentos = $resultado->fetch_assoc()) {
                              echo "<tr>
                                      <td class='p-4 border-t border-white/10'>{$equipamentos['nome']}</td>
                                      <td class='p-4 border-t border-white/10'>{$equipamentos['tipo']}</td>
                                      <td class='p-4 border-t border-white/10'>{$equipamentos['obs']}</td>
                                      <td class='p-4 border-t border-white/10 text-center'>
                                        <a href='retirar.php?retirar={$equipamentos['id']}' class='bg-[#00BCD4] hover:bg-[#0097A7] text-white py-2 px-4 rounded-full font-bold transition-colors duration-300'>
                                          Retirar
                                        </a>
                                      </td>
                                    </tr>";
                          }
                      } else {
                          echo "<tr><td colspan='4' class='p-4 border-t border-white/10 text-center text-white/80'>Nenhum equipamento disponível.</td></tr>";
                      }
                    ?>
                </tbody>
            </table>
        </div>

        <a href="tela_inicial.php" class="mt-8 inline-block bg-white/20 hover:bg-white/30 backdrop-blur-sm transition-colors duration-300 rounded-full py-3 px-8 text-sm md:text-base font-semibold">Voltar</a>
    </div>
</body>
</html>
