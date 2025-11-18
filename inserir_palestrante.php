<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Inserir Palestrante</title>
        <?php 
            include "referencias.php";
        ?>
    </head>
    <body>
        <?php

            $nome = $_POST["nome"];
            $formacao = $_POST["formacao"];
            $empresa = $_POST["empresa"];
            $biografia = $_POST["biografia"];
            $email = $_POST["email"];

            $sql = "INSERT INTO palestrante(nome,formacao,empresa,bio_resumida,email) VALUES (?,?,?,?,?)";

            $comando = $conexao->prepare($sql);

            $comando->bind_param("sssss",$nome,$formacao,$empresa,$biografia,$email);

            if ($comando->execute())
            {
                echo "<h1>Palestrante cadastrado com sucesso!</h1>";
            }
            else
            {
                echo "<h1>Erro!Confira os dados!</h1>";
            }

        ?>
    
    </body>
</html>