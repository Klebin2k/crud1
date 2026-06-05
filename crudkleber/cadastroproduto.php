<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Produtos - Kleber</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Gestão de Produtos</h2>

    <div class="card">
        <div class="card-header bg-secondary">Pesquisar Produto</div>
        <div class="card-body">
            <form action="consultaproduto.php" method="POST" class="d-flex">
                <input type="text" name="cxpesquisa" placeholder="Digite o nome do produto" required>
                <button type="submit" class="btn btn-search">Pesquisar</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-primary">Adicionar Novo Produto</div>
        <div class="card-body">
            <form action="inserirproduto.php" method="POST">
                <div class="form-group">
                    <label>Produto:</label>
                    <input type="text" name="cxproduto" required>
                </div>
                <div class="form-group">
                    <label>Quantidade:</label>
                    <input type="number" name="cxqtde" required>
                </div>
                <div class="form-group">
                    <label>Fabricante:</label>
                    <input type="text" name="cxfabricante" required>
                </div>
                <div class="form-group">
                    <label>Lote:</label>
                    <input type="number" name="cxlote" required>
                </div>
                <button type="submit" class="btn btn-primary">Gravar Produto</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>