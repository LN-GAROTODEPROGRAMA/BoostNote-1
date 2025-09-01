<?php
session_start();
include 'conexao.php'; // Inclui a conexão com o banco de dados

if ($_SESSION['usuario_nivel'] != 1) {
    header("Location: tela_inicial.php");
    exit();
}

// Lógica para processar o formulário de login
$erro_login = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE email = '$login'";
    $res = mysqli_query($conexao, $sql);
    $usuarios = mysqli_fetch_assoc($res);

    if ($usuarios && password_verify($senha, $usuarios['senha'])) {
        // Autenticação bem-sucedida
        $_SESSION['usuario_nivel'] = $usuarios['nivel'];
        $_SESSION['usuario_id'] = $usuarios['id'];
        
        // Redireciona com base no nível do usuário
        if ($usuarios['nivel'] == 1) {
            header("Location: tela_adm.php");
        } else {
            header("Location: tela_inicial.php");
        }
        exit();
    } else {
        $erro_login = "Login ou senha incorretos!";
    }
}
?>

<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>BoostNote - Login</title>
    <!-- Inclui o CDN do Tailwind CSS para todas as classes de estilo -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Define a fonte 'Inter' globalmente */
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Animação do gradiente de fundo */
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Animação de fade-in para elementos com transições suaves */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Aplica a animação de fade-in com atrasos sequenciais aos filhos diretos */
        .animate-fade-in > * {
            animation: fadeInUp 0.8s ease forwards;
            opacity: 0;
        }
        .animate-fade-in > *:nth-child(1) { animation-delay: 0.1s; }
        .animate-fade-in > *:nth-child(2) { animation-delay: 0.3s; }
        .animate-fade-in > *:nth-child(3) { animation-delay: 0.5s; }
        .animate-fade-in > *:nth-child(4) { animation-delay: 0.7s; }
        .animate-fade-in > *:nth-child(5) { animation-delay: 0.9s; }
        .animate-fade-in > *:nth-child(6) { animation-delay: 1.1s; }
    </style>
</head>
<body class="bg-[linear-gradient(-45deg,#6a11cb,#2575fc,#6a11cb,#2575fc)] bg-[length:400%_400%] animate-[gradientBG_15s_ease_infinite] flex justify-center items-center min-h-screen text-white p-4">

    <!-- Container principal com backdrop-filter, bordas arredondadas e sombra elegante -->
    <div class="bg-white/10 backdrop-blur-md rounded-[2rem] p-8 md:p-14 max-w-lg w-full text-center shadow-2xl animate-fade-in">
        
        <!-- Título -->
        <h1 class="text-4xl md:text-5xl font-extrabold mb-8 drop-shadow-lg">Acesso</h1>

        <!-- Mensagem de erro de login, se houver -->
        <?php if (!empty($erro_login)): ?>
            <div class="bg-red-500 text-white p-3 rounded-lg mb-4 text-center text-sm font-semibold">
                <?php echo $erro_login; ?>
            </div>
        <?php endif; ?>

        <!-- Formulário de Login -->
        <form method="post" action="login.php" class="space-y-6 text-left">
            <div>
                <label for="email" class="block text-sm font-medium mb-1">E-mail</label>
                <input type="email" id="email" name="email" required class="w-full p-3 rounded-lg bg-white/20 border border-white/30 placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-white/50 transition-all text-white">
            </div>
            <div>
                <label for="senha" class="block text-sm font-medium mb-1">Senha</label>
                <input type="password" id="senha" name="senha" required class="w-full p-3 rounded-lg bg-white/20 border border-white/30 placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-white/50 transition-all text-white">
            </div>
            <button type="submit" class="w-full py-4 font-bold border-2 border-white rounded-full bg-white text-purple-600 no-underline select-none transition-all duration-300 hover:bg-purple-600 hover:text-white hover:shadow-lg hover:shadow-purple-500/50 focus:outline-none focus:ring-2 focus:ring-white">
                Entrar
            </button>
        </form>

        <!-- Link para a página de registro -->
        <div class="mt-6 text-center">
            <a href="registrar.php" class="text-sm font-medium text-white/80 hover:text-white transition-colors duration-300">
                Não tem uma conta? Registre-se aqui.
            </a>
        </div>
        
    </div>

</body>
</html>
