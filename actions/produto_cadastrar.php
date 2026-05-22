<?php
// https://effmax.com.br/brcferramentas/img/img_prd_default.jpg
// Verificar se a página está sendo carregada por POST:
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar se a pessoa está logada:
    session_start();
    if (!isset($_SESSION['usuario'])) {
        header('Location: ../admin/index.php');
        exit();
    }
    require_once('../model/Produto.php');
    $p = new Produto();

    $p->nome = strip_tags($_POST['nome']);
    $p->descricao = strip_tags($_POST['descricao']);
    $p->preco = strip_tags($_POST['preco']);
    $p->estoque = strip_tags($_POST['estoque']);
    $p->id_categoria = strip_tags($_POST['id_categoria']);
    $p->id_usuario = $_SESSION['usuario']['id'];
    // Verificar se os campos foram preenchidos:
    if (empty($p->nome) || empty($p->descricao) || empty($p->preco) || empty($p->estoque) || empty($p->id_categoria)) {
        $_SESSION['alerta'] = [
            'tipo' => 'erro',
            'mensagem' => 'Preencha todos os campos para cadastrar o produto!'
        ];
        header('Location: ../admin/painel.php');
        exit();
    }
    
    // Verificar se a foto foi enviada:
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $foto = $_FILES['foto'];
        $extensao = pathinfo($foto['name'], PATHINFO_EXTENSION);
        $nome_foto = uniqid() . '.' . $extensao;
        $caminho_foto = '../fotos/' . $nome_foto;

        // Verificar o tamanho e o formato do arquivo (fazer depois)
        //...

        // Verificar se a foto foi movida:
        if (move_uploaded_file($foto['tmp_name'], $caminho_foto)) {
            $p->foto = $nome_foto;
        } else {
            $_SESSION['alerta'] = [
                'tipo' => 'erro',
                'mensagem' => 'Falha ao enviar a foto! Verifique o arquivo!'
            ];
            header('Location: ../admin/painel.php');
            exit();
        }
    } else {
        // Se não foi enviada, no banco vai ficar semfoto.jpg
        $p->foto = 'semfoto.jpg';

    }

        // Cadastrar no banco:
    try{
        $resultado = $p->cadastrar();
        if($resultado == 1){
            $_SESSION['alerta'] = [
                'tipo' => 'sucesso',
                'mensagem' => 'Produto cadastrado!'
            ];
            header('Location: ../admin/painel.php');
            exit();
        }else{
            $_SESSION['alerta'] = [
                'tipo' => 'erro',
                'mensagem' => 'Falha ao cadastrar produto!'
            ];
            header('Location: ../admin/painel.php');
            exit();
        }
    }catch(Exception $e){
        $_SESSION['alerta'] = [
                'tipo' => 'erro',
                'mensagem' => 'Erro ao cadastrar. '.$e->getMessage()
            ];
            header('Location: ../admin/painel.php');
            exit();
    }
} else {
    echo 'Essa página só pode ser carregada por POST!';
}
