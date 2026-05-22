<?php
session_start();

// produto _remover.php?id=X

 if(!isset($_SESSION['usuario'])){
        // Retornar ao login:
        header("Location: ../index.php");
        exit;
    }



// Verificar se o ID existe na URL:

    if(isset($_GET['id'])){
         // Importar a classe Contato:
        require_once('../model/Produto.php');
        // Instanciar um obj da classe Contato:
        $c = new Produto();
        //Obter o id de quem sera apagado
        $c->id = $_GET['id'];
        // Executar o DELETE:
        $linhas_apagadas = $c->apagar();

        if($linhas_apagadas == 1){
            // Show! Redirecionar de volta à agenda:
            header('Location: ../admin/painel.php');
        }else{
            echo "Falha ao apagar o produto";
        }
        
    }else{
        echo "O id precisa constar na URL";
    }


?>