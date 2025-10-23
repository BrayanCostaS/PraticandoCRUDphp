<?php
require_once 'VeiculoDAO.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $dao = new VeiculoDAO();
    $dao->excluir($id);
}

header('Location: index.php');
exit;
?>