<?php

$crm = $_POST["crm"];


$conexao = mysqli_connect("127.0.0.1","root","");

mysqli_select_db($conexao,"maternidade");

$inserir = "DELETE FROM medicos WHERE crm = '$crm';";


$resultado = mysqli_query($conexao, $inserir);

if($resultado){

echo "

<script>

alert('Médico Cadastrado com Sucesso!!!');

window.location.href = 'formularioMedicos.html';

</script>


";

}

?>
