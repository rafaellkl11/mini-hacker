<?php
const DSN = "mysql:host=localhost;dbname=mini_hacker_news";
const USUARIOBD = "root";
const SENHABD = "";

/* a conexão com o banco é um objeto Singleton */
$pdo = null;

function getConexao() {
    if (empty($pdo)) {
        $pdo = new PDO(DSN, USUARIOBD, SENHABD);
    }
    return $pdo;
}

/**
 * verifica se o usuario e a senha batem no banco.
 * 
 * @return array|null um array associativo com os dados do usuario, ou null caso o usuario/senha nao bata.
 */
function logar($usuario, $senha) {
    $user = getUsuario($usuario);
    if ($user && password_verify($senha, $user['password_hash'])) {
        return $user;
    } else {
        return null;
    }
}

/**
 * Obtem os dados de um usuario do banco.
 * @return array|null um array com os dados do usuario ou null se o usuario não existir no banco.
 */
function getUsuario($usuario) {
    $pdo = getConexao();
    $stmt = $pdo->prepare('SELECT id, username, password_hash FROM users WHERE username = ?');
    $stmt->execute(array($usuario));
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * cria um novo usuário no banco, desde que ele não exista com este nome.
 */
function criarUsuario($usuario, $senha) {
    $user = getUsuario($usuario);
    if ($user) {
        throw new ErrorException("usuario já existe.");
    }
    $pdo = getConexao();
    $stmt = $pdo->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)');
    $stmt->execute(array($usuario, password_hash($senha, PASSWORD_DEFAULT)));
}

/**
 * cria um novo comentário no banco.
 * @return int o id do novo comentário gerado.
 */
function criarComentario($post_id, $user_id, $body) {
    $pdo = getConexao();
    $stmt = $pdo->prepare('INSERT INTO comments (post_id, user_id, body) VALUES (?, ?, ?)');
    try {
        $pdo->beginTransaction();
        $stmt->execute(array($post_id, $user_id, $body));
        $id = $pdo->lastInsertId();
        $pdo->commit();
        return $id;
    } catch (PDOException $e) {
        $pdo->rollBack();
        throw $e;        
    }
}

/**
 * cria um novo post com o titulo e a url especificada.
 * @return int o id do novo post criado.
 */
function criarPost($title, $url, $user_id) {
    $pdo = getConexao();
    $stmt = $pdo->prepare('INSERT INTO posts (title, url, user_id) VALUES (?, ?, ?)');
    try {
        $pdo->beginTransaction();
        $stmt->execute(array($title, $url, $user_id));
        $id = $pdo->lastInsertId();
        $pdo->commit();
        return $id;
    } catch (PDOException $e) {
        $pdo->rollBack();
        throw $e;        
    }
}