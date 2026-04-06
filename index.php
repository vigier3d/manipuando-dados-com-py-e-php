<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <style>
        /* Estilo simples */
        body {
            font-family: Arial;
            background: #f0f0f0;
            text-align: center;
            margin-top: 100px;
        }

        .box {
            background: white;
            padding: 20px;
            display: inline-block;
            border-radius: 10px;
        }

        input {
            display: block;
            margin: 10px;
            padding: 10px;
            width: 200px;
        }

        button {
            padding: 10px;
            width: 220px;
            background: green;
            color: white;
            border: none;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Login</h2>

    <!-- Formulário envia para validar.php -->
    <form method="POST" action="validar.php">
        <input type="text" name="nome" placeholder="Usuário" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <button type="submit">Entrar</button>
    </form>
</div>

</body>
</html>