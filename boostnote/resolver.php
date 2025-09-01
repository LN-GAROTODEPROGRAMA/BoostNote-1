<?php
session_start();
include 'conexao.php'; // Inclui a conexão com o banco de dados

// Lógica para verificar se o usuário é um administrador
if ($_SESSION['usuario_nivel'] != 1) {
    header("Location: tela_inicial.php");
    exit();
}

// Lógica para resolver um problema
if (isset($_GET['resolver'])) {
    $id = intval($_GET['resolver']);
    $sql = "UPDATE equipamentos SET obs = '' WHERE id = $id";
    if ($conexao->query($sql) === TRUE) {
        header("Location: resolver.php?resolvido=1");
        exit();
    } else {
        echo "Erro ao resolver problema: " . $conexao->error;
    }
}

// Filtro por tipo para a lista de equipamentos
$filtro_tipo = isset($_GET['tipo']) ? $_GET['tipo'] : '';
$condicao = "";
if (!empty($filtro_tipo)) {
    $condicao = "AND tipo = '" . mysqli_real_escape_string($conexao, $filtro_tipo) . "'";
}
?>

<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resolver Problemas - BoostNote</title>
    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Ícones -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        @keyframes gradientBG {
            0% { background-position: 0% 50% }
            50% { background-position: 100% 50% }
            100% { background-position: 0% 50% }
        }
        @keyframes fadeInUp {
            from { opacity:0; transform: translateY(25px) }
            to { opacity:1; transform: translateY(0) }
        }
    </style>
</head>
<body class="bg-[linear-gradient(-45deg,#6a11cb,#2575fc,#6a11cb,#2575fc)] bg-[length:400%_400%] animate-[gradientBG_15s_ease_infinite] text-white min-h-screen flex flex-col items-center p-4 md:p-8">

    <!-- Navbar -->
    <nav class="w-full flex justify-between items-center py-4 px-6 fixed top-0 left-0 z-50">
        <div class="text-2xl md:text-3xl font-bold tracking-widest drop-shadow-lg">BoostNote</div>
    </nav>
    
    <!-- Container -->
    <div class="bg-white/10 backdrop-blur-md rounded-[2rem] p-8 md:p-14 max-w-5xl w-full text-center shadow-2xl mt-20 md:mt-28 animate-[fadeInUp_0.8s_ease-out_forwards]">

        <h1 class="text-4xl md:text-5xl font-extrabold mb-8 drop-shadow-lg">Resolver Problemas</h1>

        <!-- Tabela -->
        <div class="table-responsive w-full overflow-x-auto">
            <form method="GET" action="resolver.php">
                <table class="w-full text-left rounded-xl overflow-hidden bg-white/10 backdrop-blur-sm shadow-xl border-collapse">
                    <thead class="bg-white/20">
                        <tr>
                            <th class="p-4 text-sm md:text-base font-semibold text-white/90">Nome</th>
                            <th class="p-4 text-sm md:text-base font-semibold text-white/90">
                                Tipo
                                <!-- Filtro no cabeçalho -->
                                <select name="tipo" onchange="this.form.submit()" class="ml-2 bg-white/20 border-none rounded-full py-1 px-2 text-white text-sm focus:outline-none focus:ring-2 focus:ring-white">
                                    <option class="bg-gray-800" value="">Todos</option>
                                    <?php
                                    $tipos = $conexao->query("SELECT DISTINCT tipo FROM equipamentos WHERE tipo IS NOT NULL AND tipo != ''");
                                    while ($t = $tipos->fetch_assoc()) {
                                        $selected = ($filtro_tipo == $t['tipo']) ? "selected" : "";
                                        echo "<option class='bg-gray-800' value='{$t['tipo']}' $selected>{$t['tipo']}</option>";
                                    }
                                    ?>
                                </select>
                            </th>
                            <th class="p-4 text-sm md:text-base font-semibold text-white/90">Problema</th>
                            <th class="p-4 text-sm md:text-base font-semibold text-white/90 text-center">Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $conexao->query("SELECT * FROM equipamentos WHERE obs IS NOT NULL AND obs != '' $condicao ORDER BY id DESC");
                        if ($res->num_rows > 0) {
                            while ($row = $res->fetch_assoc()) {
                                echo "<tr>
                                        <td class='p-4 border-t border-white/10'>{$row['nome']}</td>
                                        <td class='p-4 border-t border-white/10'>{$row['tipo']}</td>
                                        <td class='p-4 border-t border-white/10'>{$row['obs']}</td>
                                        <td class='p-4 border-t border-white/10 text-center'>
                                          <a href='resolver.php?resolver={$row['id']}' class='bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded-full font-bold transition-colors duration-300'>
                                            Resolver
                                          </a>
                                        </td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='p-4 border-t border-white/10 text-center text-white/80'>Nenhum problema pendente.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </form>
        </div>

        <a href="tela_adm.php" class="mt-8 inline-block bg-white/20 hover:bg-white/30 backdrop-blur-sm transition-colors duration-300 rounded-full py-3 px-8 text-sm md:text-base font-semibold">Voltar</a>
    </div>
</body>
</html>
