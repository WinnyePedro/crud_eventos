<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário de Cadastro</title>

    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
        rel="stylesheet"
    >
</head>
<body class="bg-light">

    <div class="container mt-5">

        <div class="card shadow">
            <div class="card-header text-center bg-primary text-white">
                <h4>Cadastro de Palestrante</h4>
            </div>

            <div class="card-body p-4">
                <form action="inserir_palestrante.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nome Completo</label>
                        <input type="text" class="form-control" placeholder="Digite seu nome" name="nome">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Formação</label>
                        <input type="text" class="form-control" placeholder="Digite sua formação" name="formacao">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Empresa</label>
                        <input type="text" class="form-control" placeholder="Digite sua empresa" name="empresa">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="biografia">Biografia</label><br>
                        <textarea id="biografia" class="form-control" name="biografia" rows="5" cols="40" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">E-mail</label>
                        <input type="email" class="form-control" placeholder="seuemail@exemplo.com" name="email">
                    </div>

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
