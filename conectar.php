<?php
 
include "conectar.php";
 
// Corrigido: $_Post → $_POST (case-sensitive)
$nome = $_POST['nome'];
$email = $_POST['email'];
$mensagem = $_POST['mensagem'];
 
// Corrigido: "INT" → "INTO", "contatos" estava com erro de digitação?
$sql = "INSERT INTO contatos (nome, email, mensagem) VALUES ('$nome', '$email', '$mensagem')";
 
// Executa a query
if ($conexao->query($sql) === TRUE) {
    echo "Mensagem enviada com sucesso!";
} else {
    echo "Erro: " . $conexao->error;
}
 
// Fecha a conexão
$conexao->close();
 
?>