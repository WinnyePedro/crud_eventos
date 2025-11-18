<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Atualizar Palestrante</title>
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
            $id = $_POST["id"];

           $sql = "UPDATE palestrante SET nome = ?, formacao = ?, empresa = ?, bio_resumida = ?, email = ? WHERE id_palestrante = ?";

            $comando = $conexao->prepare($sql);

            $comando->bind_param("sssssi",$nome,$formacao,$empresa,$biografia,$email,$id);

            if ($comando->execute())
            {
                echo "<h1>Palestrante atualizado com sucesso!</h1>";
            }
            else
            {
                echo "<h1>Erro!Confira os dados!</h1>";
            }

        ?>
    </body>
</html> 