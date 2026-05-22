<?php
 
require_once('Banco.php');
 
class Categoria{
    //atributos (id, nome)
 public $id;
 public $nome;
 
public function cadastrar(){
         $sql = "INSERT INTO categorias (nome)
                VALUES (?)";
        $banco = Banco::conectar();
        $comando = $banco->prepare($sql);
        $comando->execute([
            $this->nome,
           
        ]);
        Banco::desconectar();
        return $comando->rowCount();
    }

    public function listar(){
        $pdo = Banco::conectar();
        $sql = "SELECT * FROM categorias ORDER BY nome";
        $comando = $pdo->prepare($sql);
        $comando->execute();
        $categorias = $comando->fetchAll(PDO::FETCH_ASSOC);
        Banco::desconectar();
        return $categorias;
        
    }
}
 
?>