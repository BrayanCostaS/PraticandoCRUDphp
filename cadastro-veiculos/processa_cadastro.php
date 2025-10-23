<?php
require_once 'Veiculo.php';
require_once 'VeiculoDAO.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $ano = $_POST['ano'];
    $placa = $_POST['placa'];
    $cor = $_POST['cor'];
    $combustivel = $_POST['combustivel'];

    $veiculo = new Veiculo($marca, $modelo, $ano, $placa, $cor, $combustivel);
    $dao = new VeiculoDAO();

    if ($dao->inserir($veiculo)) {
        echo "Veículo cadastrado com sucesso!<br>";
        echo '<a href="index.php">Cadastrar outro veículo</a>';
    } else {
        echo "Erro ao cadastrar veículo.";
    }
} else {
    header('Location: index.php');
}
?>