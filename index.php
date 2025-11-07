<?php

session_start();

$usuario = $_SESSION['usuario'] ?? null;

require_once 'util/banco.php';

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
        <?php if (empty($usuario)): ?>
            <a id="login-link" href="login.php">login</a>
        <?php else: ?>
            <a href="createPost.php">criar post</a> |
            Bem-vindo, <?= $usuario['username'] ?> | <a href="logout.php">sair</a>
        <?php endif; ?>
    </nav>
    <section id="posts">

        <?php foreach($posts as $post): ?>

        <div class="post">
            <h3 class="post"><a href="<?= $post['url'] ?>"><?= $post['title'] ?> (<?= htmlspecialchars($post['url']) ?>)</a></h3>
            <p><?= $post['votes'] ?> pontos | por <?= $post['user_id'] ?> em <?= $post['created_at'] ?> | 
            <a href="comentarios.php?post_id=<?= $post['id'] ?>">20 comentários</a></p>
        </div>

        <?php endforeach; ?>

    </section>
</body>
</html>