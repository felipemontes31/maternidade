<?php

$cpf = $_POST["cpf"];


$conexao = mysqli_connect("127.0.0.1","root","");

mysqli_select_db($conexao,"maternidade");

$inserir = "DELETE FROM pacientes WHERE cpf = '$cpf';";


$resultado = mysqli_query($conexao, $inserir);

if($resultado){

echo "

<script>

alert('Paciente Excluída com Sucesso!!!');

window.location.href = 'pacientes.html';

</script>


";

}

?>
