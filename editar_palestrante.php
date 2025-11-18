<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Palestrante</title>

    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
        rel="stylesheet"
    >
    <?php 
            include "referencias.php";
        ?>
</head>

<body class="bg-light">
    <?php
        $sql = "select * from palestrante where id_palestrante=" . $_GET['id'];
        $registros = mysqli_query($conexao, $sql);
        $row=mysqli_fetch_assoc($registros);
    ?>

    <div class="container mt-5">

        <div class="card shadow">
            <div class="card-header text-center bg-primary text-white">
                <h4>Editar palestrante</h4>
            </div>

            <div class="card-body p-4">
                <form action="atualizar_palestrante.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nome Completo</label>
                        <input type="text" class="form-control" placeholder="Digite seu nome" name="nome" value=<?php echo $row['nome'];?>>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Formação</label>
                        <input type="text" class="form-control" placeholder="Digite sua formação" name="formacao" value=<?php echo $row['formacao'];?>>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Empresa</label>
                        <input type="text" class="form-control" placeholder="Digite sua empresa" name="empresa" value=<?php echo $row['empresa'];?>>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="biografia">Biografia</label><br>
                        <textarea id="biografia" class="form-control" name="biografia" rows="5" cols="40" required ><?php echo $row['bio_resumida'];?></textarea >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">E-mail</label>
                        <input type="email" class="form-control" placeholder="seuemail@exemplo.com" name="email" value=<?php echo $row['email'];?>>
                    </div>
                        <input type="hidden" name="id" value=<?php echo $row['id_palestrante'];?>>

                    <div class="text-center">
                        <button type="submit" class="btn btn-success px-4">
                            Enviar
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script 
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
    </script>

</body>
</html>