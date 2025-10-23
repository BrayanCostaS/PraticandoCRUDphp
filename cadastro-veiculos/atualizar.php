<?php
require_once 'VeiculoDAO.php';

$id = $_POST['id'];
$marca = $_POST['marca'];
$modelo = $_POST['modelo'];
$ano = $_POST['ano'];
$placa = $_POST['placa'];
$cor = $_POST['cor'];
$combustivel = $_POST['combustivel'];

$dao = new VeiculoDAO();
$dao->atualizar($id, $marca, $modelo, $ano, $placa, $cor, $combustivel);

header('Location: index.php');
exit;
?>