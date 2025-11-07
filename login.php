<?php

/*

NOTA: esta página não lida com requisições POST que são reenviadas quando o usuário atualiza a página
logo após a submissão de um formulário.
Uma técnica para resolver isso é usar o padrão PRG: POST-Redirect-GET.

se a requisicao for POST,
significa que o usuario ta querendo logar.

entao, nos vamos fazer assim:
- vamos validar o usuario e a senha
- uma vez validados, vamos usar esses dados
  para consultar o banco de dados e ver
  se este usuario de fato existe na base
  e se a senha bate.

*/

session_start();

require_once 'util/banco.php';

$usuario = $_POST['usuario'] ?? null; // null-coalesce 
$senha = $_POST['senha'] ?? null;

$erro = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // validar a entrada do usuario
    if (empty($usuario) || empty($senha)) {
        $erro = 'Usuario e senha devem ser preenchidos.';
    } else {

        $intencao = $_POST['intencao'] ?? null;

        if ($intencao == 'login') {
            try {
                $user = logar($usuario, $senha);
                if ($user) {
                    // COLOCAR O USUARIO NA SESSAO
                    $_SESSION['usuario'] = $user;
                    // REDIRECIONAR PARA A PAGINA DE FEED
                    header('location: index.php');
                } else {
                    $erro = 'Usuario/senha nao batem';
                }
            } catch (PDOException $e) {
                die("Erro no banco: " . $e->getMessage());
            }
        } else if ($intencao == 'cadastrar') {
            try {
                criarUsuario($usuario, $senha);
                $sucesso = 'Usuario cadastrado com sucesso!';
            } catch (ErrorException $e) {
                $erro = $e->getMessage();
            } catch (PDOException $e) {
                die("Erro no banco: " . $e->getMessage());
            }
        } else {
            die("nao conheço essa intenção. Sai pra lá, bot!");
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSI News -- login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
</head>
<body>
    <h1>BSI News</h1>

    <form action="login.php" method="post">
        <p><label>Usuário: <input type="text" name="usuario" required></label></p>
        <p><label>Senha: <input type="password" name="senha" required></label></p>
        <p><button type="submit" name="intencao" value="login">Login</button> <strong>OU</strong> <button type="submit" name="intencao" value="cadastrar">Cadastrar</button></p>
        <p style="color: red"><?= $erro ?></p>
        <p style="color: green"><?= $sucesso ?? '' ?></p>
    </form>
</body>
</html>