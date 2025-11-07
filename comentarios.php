<?php

/*
vamos conectar com o bando de dados
nós vamos buscar os comentários do post
QUE POST???

QUERY STRING, ou URL SEARCH PARAMS, QUERY PARAMs.
*/
session_start();

require_once 'util/banco.php';

$post_id = $_GET['post_id'] ?? '';
$usuario = $_SESSION['usuario'] ?? null;
$user_id = $usuario['id'];
$body = $_POST['comentar'] ?? null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // validar a entrada do usuario
    if (empty($body)) {
        $erro = 'Titulo e URL devem ser preenchidos.';
    } else {

        $intencao = $_POST['intencao'] ?? null;

        if ($intencao == 'send') {
            try {
                $send = criarComentario($post_id, $user_id, $body) ;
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

if (!$post_id) {
    die("vc nao falou o post que vc quer");
}

try {
    $pdo = getConexao();
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
    $stmt->execute(array($post_id));
    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("SELECT * FROM comments WHERE post_id = ?");
    $stmt->execute(array($post_id));
    $comentarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("erro no banco: " . $e->getMessage());
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSI News -- comentários</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
</head>
<body>
    <h1>BSI News</h1>
    <nav>
        <a href="#">novos</a> |
        <a href="#">de ontem</a> |
        <a href="#">criar post</a> |
        <a id="login-link" href="#">login</a>
    </nav>
    
    <section id="post">
        <div class="post">
            <h3 class="post"><a href="<?= $post['url'] ?>"><?= $post['title'] ?> (<?= htmlspecialchars($post['url']) ?>)</a></h3>
            <p><?= $post['votes'] ?> pontos | por <?= $post['user_id']?> em <?= $post['created_at']?> | 20 comentários</p>
        </div>
    </section>

    <section id="formulario">
        <h4>Comentarios</h4>
        <form action="comentarios.php" method="post">
        <p><label><input type="text" name="comentar" required></label>
        <button type="submit" name="intencao" value="send">Comentar</button>
        
    </form>
    </section>

    <section id="comentarios">

        <?php foreach($comentarios as $comentario): ?>

        <div class="comentario">
            <p><strong><?= $comentario['user_id']?> <?= $comentario['created_at'] ?></strong></p>
            <div>
                <?= $comentario['body'] ?>
            </div>
        </div>

        <?php endforeach; ?>
    </section>

</body>
</html>