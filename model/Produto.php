<?php

require_once('Banco.php');

class Produto {

    public $id;
    public $foto;
    public $nome;
    public $descricao;
    public $preco;
    public $estoque;
    public $id_categoria;
    public $id_usuario;

    // INSERT
    public function Cadastrar() {

        $sql = "INSERT INTO produtos(nome, foto, descricao, preco, estoque, id_categoria, id_usuario)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $banco = Banco::conectar();
        $comando = $banco->prepare($sql);

        $comando->execute([
            $this->nome,
            $this->foto,
            $this->descricao,
            $this->preco,
            $this->estoque,
            $this->id_categoria,
            $this->id_usuario
        ]);

        Banco::desconectar();
        return $comando->rowCount();
    }

    // LISTAR TODOS
    public function listar_tudo() {

        $pdo = Banco::conectar();
        $sql = "SELECT * FROM produtos";
        $comando = $pdo->prepare($sql);
        $comando->execute();

        $produtos = $comando->fetchAll(PDO::FETCH_ASSOC);

        Banco::desconectar();
        return $produtos;
    }

    // LISTAR POR USUÁRIO
    public function listar_por_usuario() {

        $pdo = Banco::conectar();
        $sql = "SELECT * FROM produtos WHERE id_usuario = ?";

        $comando = $pdo->prepare($sql);
        $comando->execute([$this->id_usuario]);

        $produtos = $comando->fetchAll(PDO::FETCH_ASSOC);

        Banco::desconectar();
        return $produtos;
    }

    // LISTAR POR ID (CORRIGIDO)
    public function ListarPorID() {

        $sql = "SELECT * FROM produtos WHERE id = ?";

        $banco = Banco::conectar();
        $comando = $banco->prepare($sql);

        $comando->execute([$this->id]);

        $resultado = $comando->fetch(PDO::FETCH_ASSOC);

        Banco::desconectar();
        return $resultado;
    }

    // DELETE
    public function Apagar() {

        $sql = "DELETE FROM produtos WHERE id = ?";

        $banco = Banco::conectar();
        $comando = $banco->prepare($sql);

        $comando->execute([$this->id]);

        Banco::desconectar();
        return $comando->rowCount();
    }

    
    public function Editar() {

        $sql = "UPDATE produtos 
                SET nome = ?, 
                    foto = ?, 
                    descricao = ?, 
                    preco = ?, 
                    estoque = ?, 
                    id_categoria = ?, 
                    id_usuario = ?
                WHERE id = ?";

        $banco = Banco::conectar();
        $comando = $banco->prepare($sql);

        $comando->execute([
            $this->nome,
            $this->foto,
            $this->descricao,
            $this->preco,
            $this->estoque,
            $this->id_categoria,
            $this->id_usuario,
            $this->id
        ]);

        Banco::desconectar();
        return $comando->rowCount();
    }
}







?>