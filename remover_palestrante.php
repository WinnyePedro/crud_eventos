<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Remover Palestrante</title>
</head>
<body>
    <?php
        include "referencias.php";

        $id = $_POST["id"];

        $sql = "DELETE FROM palestrante WHERE id_palestrante = ?";

        $comando = $conexao->prepare($sql);

        $comando->bind_param("i",$id);

        if ($comando->execute())
        {
            echo "<h1>Palestrante removido!</h1>";
        }
        else
        {
            echo "<h1>Não conseguimos remover!</h1>";
        }

    ?>
    
</body>
</html>