<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Professores - Kleber</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Gestão de Professores</h2>

    <div class="card">
        <div class="card-header bg-secondary">Pesquisar Professor</div>
        <div class="card-body">
            <form action="consultaprofessor.php" method="POST" class="d-flex">
                <input type="text" name="cxpesquisa" placeholder="Digite o nome completo" required>
                <button type="submit" class="btn btn-search">Pesquisar</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-success">Adicionar Novo Professor</div>
        <div class="card-body">
            <form action="inserirprofessor.php" method="POST">
                <div class="form-group">
                    <label>Professor:</label>
                    <input type="text" name="cxprof" required>
                </div>
                <div class="form-group">
                    <label>Matéria:</label>
                    <input type="text" name="cxmateria" required>
                </div>
                <div class="form-group">
                    <label>Curso:</label>
                    <input type="text" name="cxcurso" required>
                </div>
                <button type="submit" class="btn btn-success">Gravar Professor</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>