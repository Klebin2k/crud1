<?php
include_once "factory/conexao.php";
$cod = $_POST["id"];
$excluir = "delete from tbcliente where cpdigo = '$cod' ";
$executar = mysqli_query($conn,$excluir);
if($executar==true){
        echo "



        
        ":
}


?>