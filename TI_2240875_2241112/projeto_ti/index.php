<?php
session_start();
$credenciais = 'credenciais.txt';
$erro = false;

// Verifica se os dados foram submetidos
$lines = file($credenciais, FILE_IGNORE_NEW_LINES);
$credentials = [];

foreach ($lines as $line) {
    list($user, $password_hash) = explode(";", $line);
    $credentials[trim($user)] = trim($password_hash);
}
if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    if (isset($credentials[$username]) && password_verify($password, $credentials[$username])) {

        $_SESSION["username"] = $username;
        header('Location: dashboard.php');
        exit();
        $erro = false;
    } else {
        /*echo "Password incorreta!";*/
        $erro = true;
    }
}

?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hospital Inteligente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style1.css?id=3">




</head>

<body>


    <div class="fundo">
        <div class="fundo2"> </div>

            <div class="login">
                <div class="titulo">
                    <h2>Bem-vindo à MEDTECH</h2>
                </div>
                <form method="post">
                    <div class="mb-3 position-relative">
                        <label for="username" class="form-label text-white">Nome de Utilizador</label>
                        <span class="pessoa position-absolute"></span>
                        <input type="text" class="form-control ps-5" id="username" name="username" placeholder="Introduza o nome de utilizador" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label text-white">Palavra-passe</label>
                        <input type="password" class="form-control input-icon2" id="password" name="password" placeholder="Introduza a sua password" required>
                    </div>
                    <button class="btn-custom " type="submit">Iniciar sessão</button>
                </form>
                <?php
                if ($erro == true) {
                    echo '<p class="text-danger text-center fs-6 mt-3 mb-0"> Utilizador ou palavra-passe incorretos.</p>';
                }
                ?>
            </div>
        </div>
    
    

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    
</body>

</html>