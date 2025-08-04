<?php

header('Content-Type: text/html; charset=utf-8');
/*echo $_SERVER['REQUEST_METHOD']*/
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    echo "recebi um post";

    print_r($_POST);/* imprime todas as variaveis de dentro do post*/
    if (isset($_POST['valor']) && isset($_POST['nome']) && isset($_POST['hora'])) {

        file_put_contents("sensores/" . $_POST['nome'] . "/valor.txt", $_POST['valor']);
        file_put_contents("sensores/" . $_POST['nome'] . "/data.txt", $_POST['hora']);

        /*LOG*/
        file_put_contents("sensores/" . $_POST['nome'] . "/log.txt", $_POST['hora'] . ";" . $_POST['valor'] . PHP_EOL, FILE_APPEND);
    } else {
        http_response_code(400);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == "GET") {
    if (isset($_GET['nome'])) {
        echo file_get_contents("sensores/" . $_GET['nome'] . "/valor.txt");
    } else {
        http_response_code(400);
        echo "Faltam parametros no get";
    }
    //echo "recebi um get";
} else {
    http_response_code(403);
    echo "metodo nao permitido";
}
