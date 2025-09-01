<?php 
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nome, email, senha) VALUE ('$nome','$email','$senha')";

    mysqli_query($conexao, $sql);

    header("Location: login.php?sucesso=1");
}



?>

<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Cadastro - BoostNote</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0 1rem;
    }

    .card {
      max-width: 450px;
      width: 100%;
      padding: 3rem 2.5rem;
      border-radius: 25px;
      box-shadow: 0 12px 30px rgba(0,0,0,0.25);
      background-color: #ffffffdd;
      backdrop-filter: saturate(180%) blur(12px);
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 50px rgba(0,0,0,0.35);
    }

    h2 {
      font-weight: 700;
      margin-bottom: 2rem;
      color: #3c1361;
      text-align: center;
      font-size: 2.75rem;
      user-select: none;
    }

    .form-label {
      font-weight: 600;
      color: #3c1361;
    }

    .input-group-text {
      background-color: #e9ecef;
      border: none;
      color: #6c757d;
      font-size: 1.2rem;
      width: 48px;
      justify-content: center;
      border-radius: 12px 0 0 12px;
    }

    .form-control {
      border-radius: 0 12px 12px 0;
      border: none;
      box-shadow: 0 0 8px rgba(0,0,0,0.1);
      transition: box-shadow 0.3s ease;
      font-size: 1.1rem;
      color: #333;
    }

    .form-control:focus {
      box-shadow: 0 0 10px #6a11cb;
      border-color: #6a11cb;
      outline: none;
    }

    .btn-primary {
      border-radius: 30px;
      font-weight: 600;
      font-size: 1.25rem;
      padding: 12px 0;
      background: linear-gradient(45deg, #6a11cb, #2575fc);
      border: none;
      box-shadow: 0 5px 15px rgba(101, 38, 198, 0.5);
      transition: background 0.4s ease, box-shadow 0.4s ease, transform 0.2s ease;
    }

    .btn-primary:hover,
    .btn-primary:focus {
      background: linear-gradient(135deg, #2575fc, #6a11cb);
      box-shadow: 0 8px 25px rgba(69, 93, 255, 0.7);
      transform: translateY(-3px);
      outline: none;
    }

    .btn-link {
      color: #3c1361;
      font-weight: 600;
      font-size: 1rem;
      text-decoration: underline;
      cursor: pointer;
      display: inline-block;
      margin-top: 1.5rem;
      transition: color 0.3s ease;
    }

    .btn-link:hover,
    .btn-link:focus {
      color: #6a11cb;
      text-decoration: none;
      outline: none;
    }

     .btn-voltar {
      padding: 10px 30px;
      font-size: 1rem;
      font-weight: 500;
      border: none;
      border-radius: 30px;
      background: linear-gradient(to right, #2575fc, #6a11cb);
      color: white;
      transition: all 0.3s ease;
    }


   .btn-voltar {
      background: linear-gradient(to right, #2575fc, #6a11cb);
      color: white;
    }

    .btn-voltar:hover {
      background: white;
      color: #2575fc;
    }
    

    @media (max-width: 480px) {
      .card {
        padding: 2.5rem 1.5rem;
      }
      h2 {
        font-size: 2.25rem;
      }
    }
  </style>
</head>
<body>

  <div class="card">
    <form method="POST" id="cadastroForm" novalidate>
      <h2>📋 Cadastro</h2>

      <div class="mb-4">
        <label for="nome" class="form-label">Nome</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
          <input type="text" id="nome" name="nome" class="form-control" placeholder="Seu nome completo" required autocomplete="name" />
          <div class="invalid-feedback">Por favor, informe seu nome.</div>
        </div>
      </div>

      <div class="mb-4">
        <label for="email" class="form-label">Login (Email)</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person-badge-fill"></i></span>
          <input type="email" id="email" name="email" class="form-control" placeholder="exemplo@email.com" required autocomplete="email" />
          <div class="invalid-feedback">Por favor, informe um email válido.</div>
        </div>
      </div>

      <div class="mb-5">
        <label for="senha" class="form-label">Senha</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
          <input type="password" id="senha" name="senha" class="form-control" placeholder="Crie uma senha segura" required autocomplete="new-password" minlength="6" />
          <div class="invalid-feedback">A senha deve ter pelo menos 6 caracteres.</div>
        </div>
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-primary btn-lg">Registrar</button>
      </div>

      <div class="text-center">
        <a href="login.php" class="btn-link">Já tenho conta</a>
      </div>
    </form>
  </div>

<br>

  <div class="btn-voltar-container">
    <a href="boostnote.php" class="btn-voltar">Voltar</a>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    (() => {
      'use strict'
      const form = document.getElementById('cadastroForm');
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add('was-validated')
      }, false)
    })();
  </script>

</body>
</html>

