<?php
include 'conecta.php';

//Verifica se o formulário enviou algo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_usuario = $_POST['email_usuario'] ?? '';
    $senha_usuario = $_POST['senha_usuario'] ?? '';

    // Valida os campos recebidos antes de executar a consulta.
    if (!is_string($email_usuario) || $email_usuario === '' || !filter_var($email_usuario, FILTER_VALIDATE_EMAIL) || strlen($email_usuario) > 255
        || !is_string($senha_usuario) || $senha_usuario === '' || preg_match('/^.{1,255}$/usD', $senha_usuario) !== 1) {
        $erro = "Informe um e-mail válido e uma senha de até 255 caracteres.";
    } else {
        try {
            // Query de inserção
            $sql = "INSERT INTO usuarios (email, senha) VALUES (:email_usuario, :senha_usuario)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':email_usuario', $email_usuario, PDO::PARAM_STR);
            $stmt->bindParam(':senha_usuario', $senha_usuario, PDO::PARAM_STR);
            $stmt->execute();
            header('Location: index.php'); // Redireciona para o login após o cadastro
            exit;
        } catch (PDOException $e) {
            $erro = "Não foi possível cadastrar. Verifique os dados ou tente outro e-mail.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container d-flex flex-column justify-content-center align-items-center vh-100">
        <form method="POST" action="" class="w-100" style="max-width: 400px;">
            <div class="d-flex justify-content-center mb-4">
                <img src="https://placehold.co/150x70?text=Meu%20App" alt="Logo" class="img-fluid mb-4">
            </div>
            <h1 class="h3 mb-3 fw-normal text-center">Cadastre-se</h1>
            <?php if (isset($erro)): ?>
                <div class="alert alert-danger"><?php echo $erro; ?></div>
            <?php endif; ?>
            <div class="form-floating mb-3">
                <input type="text" name="email_usuario" class="form-control" placeholder="E-mail de usuário" required>
                <label>E-mail de usuário</label>
            </div>
            <div class="form-floating mb-3">
                <input type="password" name="senha_usuario" class="form-control" placeholder="Senha" required>
                <label>Senha</label>
            </div>
            <button class="w-100 btn btn-lg btn-primary" type="submit">Cadastrar</button>
            <a class="w-100 btn btn-lg btn-secondary mt-3" href="inicio.php">Voltar</a>
        </form>
    </div>
</body>

</html>