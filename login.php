<?php
$usuario = $_POST["usuario"] ?? "";
$senha = $_POST["senha"] ?? "";

if ($usuario === "admin" && $senha === "1234") {
    require_once("funcoes.php");
    header ("location: painel.php");
    exit;
    } else {
        echo "Usuário ou senha inválidos.";
    }