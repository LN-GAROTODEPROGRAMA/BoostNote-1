<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>BoostNote - Bem-vindo</title>
    <!-- Inclui o CDN do Tailwind CSS para todas as classes de estilo -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Define a fonte 'Inter' globalmente para um visual moderno e profissional */
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Animação do gradiente de fundo - mantida para um efeito visual incrível */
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
            opacity: 0; /* Garante que os elementos comecem invisíveis */
        }
        .animate-fade-in > *:nth-child(1) { animation-delay: 0.1s; }
        .animate-fade-in > *:nth-child(2) { animation-delay: 0.5s; }
        .animate-fade-in > *:nth-child(3) { animation-delay: 0.9s; }
    </style>
</head>
<!-- Body com o gradiente de fundo e as classes de layout flexbox do Tailwind -->
<body class="bg-[linear-gradient(-45deg,#6a11cb,#2575fc,#6a11cb,#2575fc)] bg-[length:400%_400%] animate-[gradientBG_15s_ease_infinite] flex justify-center items-center min-h-screen text-white p-4">

    <!-- Container principal com backdrop-filter, bordas arredondadas e sombra elegante -->
    <div class="bg-white/10 backdrop-blur-md rounded-[2rem] p-8 md:p-14 max-w-lg w-full text-center shadow-2xl animate-fade-in">

        <!-- Título principal com design diferenciado -->
        <h1 class="text-6xl md:text-7xl font-black tracking-wider leading-none mb-10 drop-shadow-lg">BOOST<br>NOTE</h1>
        
        <!-- Botão de Login com estilo moderno e transição no hover -->
        <a href="login.php" class="inline-block w-full sm:w-auto px-12 py-4 text-xl font-bold border-2 border-white rounded-full bg-transparent text-white no-underline select-none transition-all duration-300 hover:bg-white hover:text-purple-600 hover:shadow-lg hover:shadow-purple-500/50 focus:outline-none focus:ring-2 focus:ring-white">
            Login
        </a>
        
        <!-- Botão de Registro com a mesma estética do login -->
        <a href="registrar.php" class="inline-block w-full sm:w-auto mt-4 sm:ml-4 px-12 py-4 text-xl font-bold border-2 border-white rounded-full bg-transparent text-white no-underline select-none transition-all duration-300 hover:bg-white hover:text-purple-600 hover:shadow-lg hover:shadow-purple-500/50 focus:outline-none focus:ring-2 focus:ring-white">
            Não tem uma conta?
        </a>

    </div>

</body>
</html>
