<?php

session_start();

require_once 'util/banco.php';

$title = $_POST['titulo'] ?? null; // null-coalesce 
$url = $_POST['link'] ?? null;
$usuario = $_SESSION['usuario'] ?? null;
$id = $usuario['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // validar a entrada do usuario
    if (empty($title) || empty($url)) {
        $erro = 'Titulo e URL devem ser preenchidos.';
    } else {

        $intencao = $_POST['intencao'] ?? null;

        if ($intencao == 'send') {
            try {
                $send = criarPost($title, $url, $id) ;
                if ($send) {
                    // REDIRECIONAR PARA A PAGINA DE FEED
                    header('location: index.php');
                } else {
                    $erro = 'erro';
                }
            } catch (PDOException $e) {
                die("Erro no banco: " . $e->getMessage());
            }
        } else {
            die("nao conheço essa intenção. Sai pra lá, bot!");
        }
    }
}
try {
    $pdo = getConexao();

    $stmt = $pdo->prepare("SELECT * FROM posts /*WHERE DAY(created_at) = DAY(NOW())*/ ORDER BY votes DESC, created_at DESC");
    $stmt->execute();
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("ocorreu um erro no banco: " . $e->getMessage());
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSI News - Feed</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
</head>
<body>
    <h1>BSI News</h1>
    <nav>
        <a href="#">novos</a> |
        <a href="#">de ontem</a> |
        <a href="createPost.php">criar post</a> |
        <?php if (empty($usuario)): ?>
        <a id="login-link" href="login.php">login</a>
        <?php else: ?>
        Bem-vindo, <?= $usuario['username'] ?> | <a href="logout.php">sair</a>
        <?php endif; ?>
    </nav>
    <h3>Preencha as informações abaixo para criar o post.</h3>
    <form action="createPost.php" method="post">
        <p><label>Titulo: <input type="text" name="titulo" required></label></p>
        <p><label>Link: <input type="text" name="link" required></label></p>

        <p><button type="submit" name="intencao" value="send">Enviar</button>
        
    </form>

</section>