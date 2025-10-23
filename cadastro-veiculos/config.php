<?php
class Conexao {
    private static $instance;

    public static function getConexao() {
        if (!isset(self::$instance)) {
            self::$instance = new PDO(
                'mysql:host=localhost;dbname=cadastro_veiculos;charset=utf8', 
                'root', 
                ''
            );
            
            self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        return self::$instance;
    }
}
?>