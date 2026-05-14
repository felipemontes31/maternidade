<?php

$cpf_mae = $_POST["cpf_mae"];
$peso = $_POST["peso"];
$tamanho = $_POST["tamanho"];
$data_nascimento = $_POST["data_nascimento"];
$hora = $_POST["hora"];
$obs = $_POST["obs"];

$conexao = mysqli_connect("127.0.0.1","root","");

mysqli_select_db($conexao,"maternidade");

$inserir = "INSERT INTO recem(cpf_mae, peso, tamanho, data_nascimento, hora, obs) 
values ('$cpf_mae', $peso, $tamanho, $data_nascimento, '$hora', '$obs');";


$resultado = mysqli_query($conexao, $inserir);

if($resultado){

echo "

<script>

alert('Recém Nascido Cadastrado com Sucesso!!!');

window.location.href = 'CadastrarRN.html';

</script>


";

}

?>