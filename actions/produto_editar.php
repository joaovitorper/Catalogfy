<?php

session_start();

require_once('../model/Produto.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $p = new Produto();

    $p->id = $_POST['id'];
    $p->nome = $_POST['nome'];
    $p->descricao = $_POST['descricao'];
    $p->preco = $_POST['preco'];
    $p->estoque = $_POST['estoque'];
    $p->id_categoria = $_POST['id_categoria'];


    $p->id_usuario = $_SESSION['usuario']['id'];

    // foto
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {

        $foto_nome = uniqid() . '_' . basename($_FILES['foto']['name']);
        $foto_caminho = '../fotos/' . $foto_nome;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $foto_caminho)) {
            $p->foto = $foto_nome;
        }
    }else {
        // Se não for enviada uma nova foto, manter a antiga
        // Para isso, precisamos buscar a foto atual do produto no banco
        $produto_atual = $p->ListarPorID();
        $p->foto = $produto_atual['foto'];
    }

    if ($p->Editar()) {
        header('Location: ../admin/painel.php?msg=editado');
        exit();
    } else {
        header('Location: ../admin/painel.php?msg=erro');
        exit();
    }

} else {
    header('Location: ../admin/painel.php');
    exit();
}