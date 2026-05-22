<?php


    if($_SERVER['REQUEST_METHOD'] === 'POST'){
     
        require_once('../model/Usuario.php');
     
        $u = new Usuario();
        // Obter os dados vindos do POST:
        $u->nome_completo = strip_tags($_POST['nome_completo']);
        $u->email = strip_tags($_POST['email']);
        $u->senha = strip_tags($_POST['senha']);

        // Verificar se os campos foram preenchidos:
        if(empty($u->nome_completo) || empty($u->email) || empty($u->senha) || !filter_var($u->email, FILTER_VALIDATE_EMAIL)){
            echo "Os campos nome completo, e-mail e senha são obrigatórios, e o e-mail deve ser válido.";
            exit;
        }

        $resultado = $u->cadastrar();
        echo $resultado;
        if($resultado == 1){
            header('Location: ../admin/index.php');
        }else{
            echo "Problema ao cadastrar usuário.";
        }

    }else{
        echo 'Essa página só pode ser carregada por POST!';
    }

?>