<?php

// Recebe os dados do formulário
$nome = $_POST['nome'];
$senha = $_POST['senha'];

/*
    Aqui chamamos o Python passando os dados
    escapeshellarg evita problemas de segurança
*/
$comando = "python script.py " . escapeshellarg($nome) . " " . escapeshellarg($senha);

// Executa o script Python
$resultado = shell_exec($comando);

// Remove espaços extras
$resultado = trim($resultado);

// Verifica retorno do Python
if ($resultado == "OK") {
    echo "<h2 style='color:green'>Acesso liberado</h2>";
} else {
    echo "<h2 style='color:red'>Usuário ou senha inválidos</h2>";
}

?>