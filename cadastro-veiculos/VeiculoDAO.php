<?php
require_once 'config.php';
require_once 'Veiculo.php';

class VeiculoDAO {
    private $con;

    public function __construct() {
        $this->con = Conexao::getConexao();
    }

    public function inserir(Veiculo $veiculo) {
        $sql = "INSERT INTO veiculos (marca, modelo, ano, placa, cor, combustivel)
                VALUES (:marca, :modelo, :ano, :placa, :cor, :combustivel)";
        $stmt = $this->con->prepare($sql);
        $stmt->bindValue(':marca', $veiculo->getMarca());
        $stmt->bindValue(':modelo', $veiculo->getModelo());
        $stmt->bindValue(':ano', $veiculo->getAno());
        $stmt->bindValue(':placa', $veiculo->getPlaca());
        $stmt->bindValue(':cor', $veiculo->getCor());
        $stmt->bindValue(':combustivel', $veiculo->getCombustivel());
        return $stmt->execute();
    }

    public function listarTodos() {
    $sql = "SELECT * FROM veiculos ORDER BY id DESC";
    $stmt = $this->con->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function excluir($id) {
    $sql = "DELETE FROM veiculos WHERE id = :id";
    $stmt = $this->con->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    return $stmt->execute();
    }

    public function atualizar($id, $marca, $modelo, $ano, $placa, $cor, $combustivel)
    {
        $sql = "UPDATE veiculos SET 
                marca = :marca, 
                modelo = :modelo, 
                ano = :ano, 
                placa = :placa, 
                cor = :cor, 
                combustivel = :combustivel 
            WHERE id = :id";
        $stmt = $this->con->prepare($sql);
        $stmt->bindValue(':marca', $marca, PDO::PARAM_STR);
        $stmt->bindValue(':modelo', $modelo, PDO::PARAM_STR);
        $stmt->bindValue(':ano', $ano, PDO::PARAM_INT);
        $stmt->bindValue(':placa', $placa, PDO::PARAM_STR);
        $stmt->bindValue(':cor', $cor, PDO::PARAM_STR);
        $stmt->bindValue(':combustivel', $combustivel, PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>