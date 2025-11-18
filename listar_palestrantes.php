<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Palestrante</title>

     <?php 
            include "referencias.php";
        ?>

</head>
<body>
    <?php
    $sql = "select * from palestrante ";
    $registros = mysqli_query($conexao, $sql);

    ?>

    <div class="container py-5">

  <h2 class="mb-4 text-center">Palestrantes</h2>

  <table class="table table-striped table-bordered table-hover">
    <thead class="table-dark text-center">
      <tr>
        <th>Nome</th>
        <th>Formação</th>
        <th>Empresa</th>
        <th>Biografia resumida</th>
        <th>Email</th>
        <th>Ações</th>

      </tr>
    </thead>
    <tbody>

      <?php if (mysqli_num_rows($registros) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($registros)): ?>
          <tr>
            <td><?= $row['nome']; ?></td>
            <td><?= $row['formacao']; ?></td>
            <td><?= $row['empresa']; ?></td>
            <td><?= $row['bio_resumida']; ?></td>
            <td><?= $row['email']; ?></td>

            <td class="text-center">
                <form action="editar_palestrante.php" method="get">
                    <input type="hidden" name="id" value=<?php echo $row['id_palestrante'];?>>
                    <button class="btn btn-sm btn-primary" type="submit">Editar</button>
                </form>

                <form action="remover_palestrante.php" method="post">
                    <input type="hidden" name="id" value=<?php echo $row['id_palestrante'];?>>
                    <button class="btn btn-sm btn-danger" type="submit">Apagar</button>
                </form>
            </td>

          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr>
          <td colspan="4" class="text-center">Nenhum registro encontrado...</td>
        </tr>
      <?php endif; ?>

    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
mysqli_close($conexao);
?>

</body>
    