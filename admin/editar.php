<?php

require_once('../model/Produto.php');
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: painel.php');
    exit();
}

$p = new Produto();
$p->id = $_GET['id'];

$dados_produto = $p->ListarPorID();

if (!$dados_produto) {
    header('Location: painel.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Produto</title>

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">

<style>
body {
    background: #eef1f5;
    font-family: Arial;
}

.box {
    max-width: 520px;
    margin: 50px auto;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #ddd;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

h1 {
    font-size: 22px;
    text-align: center;
    margin-bottom: 20px;
    font-weight: 600;
}

.form-group label {
    font-weight: 500;
}

.form-control,
.form-control-file {
    border-radius: 8px;
}

.btn {
    width: 100%;
    border-radius: 8px;
    padding: 10px;
}

.top {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 15px;
}
</style>

</head>

<body>

<div class="box">

<h1>Editar Produto</h1>

<div class="top">
    <a class="btn btn-secondary" href="painel.php">← Voltar</a>
</div>

<form action="../actions/produto_editar.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $dados_produto['id']; ?>">

<div class="form-group">
    <label>Nome</label>
    <input type="text" class="form-control" name="nome" value="<?= $dados_produto['nome']; ?>" required>
</div>

<div class="form-group">
    <label>Descrição</label>
    <textarea class="form-control" name="descricao" required><?= $dados_produto['descricao']; ?></textarea>
</div>

<div class="form-group">
    <label>Preço</label>
    <input type="number" step="0.01" class="form-control" name="preco" value="<?= $dados_produto['preco']; ?>" required>
</div>

<div class="form-group">
    <label>Estoque</label>
    <input type="number" class="form-control" name="estoque" value="<?= $dados_produto['estoque']; ?>" required>
</div>

<div class="form-group">
    <label>Categoria</label>
    <input type="number" class="form-control" name="id_categoria" value="<?= $dados_produto['id_categoria']; ?>" required>
</div>

<div class="form-group">
    <label>Foto</label>
    <input type="file" class="form-control-file" name="foto">
    <small class="text-muted">Deixe em branco para manter a atual</small>
</div>

<button type="submit" class="btn btn-primary">Salvar Alterações</button>

</form>

</div>

</body>
</html>