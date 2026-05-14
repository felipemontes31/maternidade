<?php

$numero = $_POST["numero"];


$conexao = mysqli_connect("127.0.0.1","root","");

mysqli_select_db($conexao,"maternidade");

$inserir = "DELETE FROM recem WHERE numero = $numero;";


$resultado = mysqli_query($conexao, $inserir);

if($resultado){

echo "

<script>

alert('RN Excluído com Sucesso!!!');

window.location.href = 'CadastrarRN.html';

</script>


";

}

?>
