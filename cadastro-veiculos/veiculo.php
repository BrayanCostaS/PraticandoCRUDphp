<?php
class Veiculo {
    private $marca, $modelo, $ano, $placa, $cor, $combustivel;

    public function __construct($marca, $modelo, $ano, $placa, $cor, $combustivel) {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->ano = $ano;
        $this->placa = $placa;
        $this->cor = $cor;
        $this->combustivel = $combustivel;
    }

    public function getMarca() { return $this->marca; }
    public function getModelo() { return $this->modelo; }
    public function getAno() { return $this->ano; }
    public function getPlaca() { return $this->placa; }
    public function getCor() { return $this->cor; }
    public function getCombustivel() { return $this->combustivel; }
}
?>