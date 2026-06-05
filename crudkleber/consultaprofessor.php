<?php
    if($_POST["cxpesquisa"] != ""){
       include_once "factory/conexao.php";
       $nome = $_POST["cxpesquisa"];
       $consulta = "SELECT * FROM tbprofessor WHERE professor = '$nome'";
       $executar = mysqli_query($conn, $consulta);
       $campos = mysqli_fetch_array($executar); 
       
       if(!$campos){
           echo "<script>
                 alert('Dados não localizados');
                 window.location.href = 'cadprofessor.php';   
              </script>";
           exit;
       }
    } else {
        echo "<script>
                alert('Campo em branco, digite um nome');
                window.location.href='cadprofessor.php';
            </script>";
        exit;
    }
?>   
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resultado da Consulta - Kleber</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <div class="card-header bg-info">Detalhes do Professor</div>
        <div class="card-body">
            <div class="form-group">
                <label>Professor:</label>
                <div class="info-box"><?php echo $campos['professor']; ?></div>
            </div>
            <div class="form-group">
                <label>Matéria:</label>
                <div class="info-box"><?php echo $campos['materia']; ?></div>
            </div>
            <div class="form-group">
                <label>Curso:</label>
                <div class="info-box"><?php echo $campos['curso']; ?></div>
            </div>
            
            <div class="actions-row">
                <a href="areadealterarprofessor.php?id=<?php echo $campos['codigo']; ?>" class="btn btn-warning">Alterar</a>
                <a href="deletarprofessor.php?id=<?php echo $campos['codigo']; ?>" class="btn btn-danger" onclick="return confirm('Tem certeza que deseja excluir?');">Excluir</a>
                <a href="cadprofessor.php" class="btn btn-secondary">Voltar</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>