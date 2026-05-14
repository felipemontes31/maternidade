<?php

$crm_medico = $_POST["crm_medico"];


$conexao = mysqli_connect("127.0.0.1","root","");

mysqli_select_db($conexao,"maternidade");

$inserir = "DELETE FROM pagamento WHERE crm_medico = $crm_medico;";


$resultado = mysqli_query($conexao, $inserir);

if($resultado){

echo "

<script>

alert('Pagamento Excluído com Sucesso!!!');

window.location.href = 'cadastrarpagamentos.html';

</script>


";

}

?>
