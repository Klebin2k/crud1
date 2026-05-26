<?php
include_once "factory/conexao.php";
$cod = $_POST["id"];
$excluir = "delete from tbcliente where cpdigo = '$cod' ";
$executar = mysqli_query($conn,$excluir);
if($executar==true){
        echo "
            <script>
                alert('Cliente Excluido com sucesso.');
                window.location.href = 'index.php';
            </script>
        ":
}else{
    echo "Erro de conexão com o banco, 404";
}


}


?>