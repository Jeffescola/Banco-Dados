
<?php

require("conector.php");

if (isset($_POST)) {

    $nome = $_POST['nome'];
    $sobre_nome = $_POST['sobre_nome'];
    $email = $_POST['email'];
    $senha = md5($_POST['senha']);
    //$senha = $_POST['senha'];

    $query = "INSERT INTO tb_tblpessoa (nome, sobre_nome, email, senha) 
    VALUES ('$nome', '$sobre_nome', '$email', '$senha')";

    $stmt = $pdo->prepare($query);
    $stmt->execute();

    header("Location: index.php?criado=sucesso");
}