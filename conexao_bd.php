<?php

$servidor = "localhost";
$usuario = "root";
$senha = "";
$bd = "crud_gestaoevento";

global $conexao;
$conexao = mysqli_connect($servidor, $usuario, $senha, $bd);

if (!$conexao) {
    die("Falha na conexão" . mysqli_connect_error());
}
